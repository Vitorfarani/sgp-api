<?php 

namespace App\Interfaces;

interface ClienteInterface extends BaseInterface
{
    public function checkName(array $cliente);
}
