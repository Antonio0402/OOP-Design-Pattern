<?php

namespace PetsCustomPostType;

use PetsCustomPostType\PetDataConverter;

class PetImporter
{
    public function __construct(
        private PetDataConverter $converter
    ) {
    }

    /**
     * Import a pet data file.
     *
     * @param string $filename
     *
     * @return bool|WP_Error
     */
    public function import_from_file($filename)
    {
        if (!is_readable($filename)) {
            return new WP_Error('file_unreadable', sprintf('Unable to read "%" pet data file.', $filename));
        }

        $pet_data = file($filename, FILE_IGNORE_NEW_LINES);

        if (!is_array($pet_data)) {
            return new WP_Error('parse_error', sprintf('Failed to parse the "%" pet data file.', $filename));
        }

        $pets = $this->converter->convert($pet_data);

        foreach ($pets as $pet) {
            $this->add_pet($pet);
        }

        return true;
    }

    /**
        * Add a new customer into the WordPress database.
        *
        * @param array $pet
        *
        * @return int|WP_Error
        */

    private function add_pet(array $pet)
    {

        $pet_id = wp_insert_post(array(
              'post_type' => 'pet',
              'post_title' => $pet['name'],
              'post_status' => 'publish',
              'meta_input' => array(
                'species' => $pet['species'],
                'favFood' => $pet['favFood'],
                'birthYear' => $pet['birthyear'],
                'weight' => $pet['weight'],
                'favColor' => $pet['favColor'],
                'favHobby' => $pet['favHobby']
              )
            ), true);

        if ($pet_id instanceof WP_Error) {
            return $pet_id;
        }

        update_post_meta($pet_id, 'name', $pet['name']);

        return $pet_id;

    }
}
