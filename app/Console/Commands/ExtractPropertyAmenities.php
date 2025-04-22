<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Str;
use DB;
use Botble\RealEstate\Models\Feature;
class ExtractPropertyAmenities extends Command
{
    protected $signature = 'properties:extract-amenities';
    protected $description = 'Extract amenities from Excel files in property folders';

    public function handle()
    {
        $basePath = public_path('storage/properties');
        $properties = File::directories($basePath);
        $allAmenities = [];

        // $this->info("\n📋 properties: ".count($properties)."\n");

        foreach ($properties as $propertyPath) {
            // $this->info("\n📋 propertiy: ".$propertyPath."\n");
            $excelFiles = File::files($propertyPath);

            foreach ($excelFiles as $file) {
                $extension = $file->getExtension();
                // $this->info("\n📋 file: ".$file."\n");
                if (in_array($extension, ['xls', 'xlsx'])) {
                    try {
                        // $this->info("\n📋 inside file: ".$file."\n");
                        $spreadsheet = IOFactory::load($file->getPathname());
                        $sheetNames = $spreadsheet->getSheetNames();

                        if (in_array('Basic Details', $sheetNames)) {
                            $sheet = $spreadsheet->getSheetByName('Basic Details');
                            $rows = $sheet->toArray();
                            $propertyTitle = '';

                            foreach ($rows as $row) {
                                if (isset($row[0]) && strtolower(trim($row[0])) === 'title') {
                                    $propertyTitle = trim($row[1] ?? '');
                                    break;
                                }
                            }
                        }
                        if( !empty($propertyTitle) ){
                            $property = DB::table('re_properties')->where('title', $propertyTitle)->first();
                            if(!$property){
                                $this->error("❌ Failed to find property  {$propertyTitle}");
                                \Log::error("❌ Failed to find property  {$propertyTitle}");
                                break;
                            }

                        }

                        if (in_array('Amenities', $sheetNames)) {
                            $sheet = $spreadsheet->getSheetByName('Amenities');
                            $rows = $sheet->toArray();

                            if (isset($rows[0][0]) && strtolower(trim($rows[0][0])) == 'amenities') {
                                $amenities = [];

                                for ($i = 1; $i < count($rows); $i++) {
                                    $value = trim($rows[$i][0]);
                                    if (!empty($value)) {
                                        $amenities[] = $value;
                                    }
                                }

                                $folderName = basename($propertyPath);
                                $allAmenities[$folderName] = $amenities;

                                $amids = [];
                                foreach ($amenities as $am) {
                                    $am = trim($am);
                                    if (!empty($am)) {
                                        $amen = Feature::where('name', $am)->first();
                                        if (!$amen) {
                                            $feat = new Feature();
                                            $feat->name = $am;
                                            $feat->save();
                                            $amids[] = $feat->id;
                                        } else {
                                            $amids[] = $amen->id;
                                        }
                                    }
                                }
                                if (!empty($amids)) {
                                    DB::table('re_property_features')->where(['property_id' => $property->id])->delete();
                                    foreach ($amids as $am) {
                                        DB::table('re_property_features')->insert([
                                            'property_id' => $property->id,
                                            'feature_id' => $am,
                                        ]);
                                    }
                                }

                                $this->info("✅ Amenities extracted from: {$folderName}");
                            }
                        }
                        $floorPlans = [];
                        if (in_array('Floor Plan Details', $sheetNames)) {
                            $sheet = $spreadsheet->getSheetByName('Floor Plan Details');
                            $rows = $sheet->toArray();

                            if (
                                isset($rows[0][0], $rows[0][1]) &&
                                strtolower(trim($rows[0][0])) === 'type' &&
                                strtolower(trim($rows[0][1])) === 'area'
                            ) {

                                for ($i = 1; $i < count($rows); $i++) {
                                    $rawType = trim($rows[$i][0] ?? '');
                                    $rawArea = trim($rows[$i][1] ?? '');
                                    $areaValue = null;
                                    $areaUnit = null;

                                    if (preg_match('/([\d.,]+)\s*(sqft|meter|m²|sq\.? ?ft|sqm)/i', $rawArea, $areaMatches)) {
                                        $areaValue = floatval(str_replace(',', '', $areaMatches[1]));
                                        $areaUnit = strtolower($areaMatches[2]);
                                    }

                                    if (!empty($rawType)) {
                // Attempt to separate "1BR" from "Townhouse"
                                        if (preg_match('/^(\d+BR)\s+(.*)$/i', $rawType, $matches)) {
                                            $bedroom = $matches[1];
                                            $type = $matches[2];
                                        } else {
                    // fallback if it doesn't match expected format
                                            $bedroom = null;
                                            $type = $rawType;
                                        }

                                        $floorPlans[] = [
                                            'bedroom' => $bedroom,
                                            'type' => $type,
                                            'area_value' => $areaValue,
                                            'area_unit' => $areaUnit,
                                        ];
                                        $property->square = $areaValue;

                                    }
                                }

                                $allAmenities[$folderName . '_floor_plans'] = $floorPlans;
                                $this->info("✅ Floor Plan Details extracted from: {$folderName}");
                            }
                        }
                        DB::table('re_properties')
            ->where('id', $property->id)
            ->update(['square' => $areaValue]);

                        break; // stop after processing one Excel file
                    } catch (\Exception $e) {
                        $this->error("❌ Failed in {$file->getFilename()} of {$propertyPath}");
                        \Log::error("Excel read error: " . $e->getMessage());
                    }
                }
            }
        }

        $this->info("\n📋 Extracted Data:\n");

        foreach ($allAmenities as $property => $data) {
            if (Str::endsWith($property, '_floor_plans')) {
                $propertyName = Str::replaceLast('_floor_plans', '', $property);
                $this->line("🏗️ Floor Plans for Property: $propertyName");

                foreach ($data as $plan) {
                    $this->line("- Bedroom: {$plan['bedroom']}, Type: {$plan['type']}, Area: {$plan['area_value']} {$plan['area_unit']}");
                }
            } else {
                $this->line("🏡 Amenities for Property: $property");
                foreach ($data as $amenity) {
                    $this->line("- $amenity");
                }
            }

            $this->line("");
        }

        return 0;
    }
}
