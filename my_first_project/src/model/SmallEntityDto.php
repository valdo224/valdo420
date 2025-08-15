<?php

namespace SmallEntity\Model;

use Symfony\Component\Validator\Constraints as Assert;

class SmallEntityDto
{
    public function __construct(

        #[Assert\NotBlank]
        public int $id,

        #[Assert\NotBlank]
        public string $name,

        #[Assert\NotBlank]
        public int $price,

        #[Assert\NotBlank]
        public string $description,
    ){

}
}