<?php

namespace BigEntity\Model;

use Symfony\Component\Validator\Constraints as Assert;

class BigEntityDto
{
    public function __construct(


        #[Assert\NotBlank]
        public string $ageId,

        #[Assert\NotBlank]
        public int $quantity

    ){

}
}