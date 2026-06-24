<?php

namespace PetsCustomPostType;

interface PetDataConverter
{
    /**
     * Convert the given data array into an array of customers. The returned
     * array should use the following format:
     *
     * array(
     *     array(
    *         'species' => string(species of pet)
              'favFood' => string(favorite food of pet)
              'birthYear' => number(birth year of pet from 2006 - 2021)
              'weight' => number(weight of pet from 1 - 100)
              'favColor' => string(favorite color of pet)
              'favHobby' => string(favorite hobby of pet)
     *     )
     * )
     *
     * @param array $data
     *
     * @return array
     */
    public function convert(array $data);
}
