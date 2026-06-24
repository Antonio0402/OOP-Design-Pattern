<?php

namespace PetsCustomPostType;

use PetsCustomPostType\PetDataConverter;

class CSVPetDataConverter implements PetDataConverter
{
    /**
     * Convert the given CSV data array into an array of pets. The returned
     * array should use the following format:
     *
     * @param array $data
     *
     * @return array
     */
    public function convert(array $data)
    {
        $pets = array();

        foreach ($data as $row) {
            $row = str_getcsv($row);
            $pets[] = array(
                'name' => $row[0],
                'species' => $row[1],
                'favFood' => $row[2],
                'birthYear' => $row[3],
                'weight' => $row[4],
                'favColor' => $row[5],
                'favHobby' => $row[6]
            );
        }

        return $pets;
    }
}
