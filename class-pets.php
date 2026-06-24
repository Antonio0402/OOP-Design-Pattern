<?php

namespace PetsCustomPostType;

class Pets implements \ArrayAccess
{
    public const PET_PROPERTIES = [
        'birthyear',
        'weight',
        'name',
        'species',
        'favColor',
        'favFood',
        'favHobby',
    ];
    private function __construct(
        private string $name,
        private string $species,
        private string $favColor,
        private string $favFood,
        private string $favHobby,
        private int $birthyear,
        private int $weight
    ) {
    }

    /**
         * Creates a new pet from a post object.
         *
         * @param WP_Post $post
         *
         * @return Pets|null
         */

    public static function from_posts(WP_Post $post)
    {
        if ($post->post_type === 'pets') {
            $is_valid_post = array_every(self::PET_PROPERTIES, function ($property) use ($post) {
                return get_post_meta($post->ID, $property, true);
            });

            if (!$is_valid_post) {
                return false;
            }
            return new self($post);
        }
    }

    public static function from_api($object)
    {
        if (is_string($object)) {
            return new self($object);
        } elseif (is_array($object)) {
            if (self::isValidPet($object)) {
                return self::from_array($object);
            }
        } elseif (is_object($object)) {
            if (self::isValidPet($object)) {
                return self::from_array(self::serialize_pet_object($object));
            }
        }
        return null;
    }

    private static function isValidPet($pet)
    {
        if (is_array($pet)) {
            foreach (self::PET_PROPERTIES as $property) {
                if (!isset($pet[$property])) {
                    return false;
                }
            }

            return true;
        }

        if (is_object($pet)) {
            foreach (self::PET_PROPERTIES as $property) {
                if (!isset($pet->{$property})) {
                    return false;
                }
            }

            return true;
        }

        return false;
    }

    private static function serialize_pet_object(object $pet): array
    {
        $data = [];

        foreach (self::PET_PROPERTIES as $property) {
            $data[$property] = $pet->{$property};
        }

        return $data;
    }

    private static function from_array(array $pet): self
    {
        return new self(
            $pet['name'],
            $pet['species'],
            $pet['favColor'],
            $pet['favFood'],
            $pet['favHobby'],
            (int) $pet['birthyear'],
            (int) $pet['weight']
        );
    }

    public function __get(string $property)
    {
        if (in_array($property, self::PET_PROPERTIES, true)) {
            return $this->{$property};
        }
    }

    public function offsetExists($offset): bool
    {
        return in_array($offset, self::PET_PROPERTIES, true);
    }

    public function offsetGet($offset): mixed
    {
        if (in_array($offset, self::PET_PROPERTIES, true)) {
            return $this->{$offset};
        }
        return null;
    }

    public function offsetSet($offset, $value): void
    {
        if (in_array($offset, self::PET_PROPERTIES, true)) {
            $this->{$offset} = $value;
        }
    }

    public function offsetUnset($offset): void
    {
        if (in_array($offset, self::PET_PROPERTIES, true)) {
            if ($offset === 'birthyear' || $offset === 'weight') {
                $this->{$offset} = 0;
                return;
            }

            $this->{$offset} = '';
        }
    }
}
