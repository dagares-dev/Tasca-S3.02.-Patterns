<?php
declare(strict_types=1);

class Wallet implements Item
{
    public function describe(): string
    {
        return "the wallet to carry my documents";
    }
}

class HouseKeys implements Item
{
    public function describe(): string
    {
        return "the house keys to open the door";
    }
}

class Smartphone implements Item
{
    public function describe(): string
    {
        return "the smartphone to stay in touch";
    }
}

class CarKeys implements Item
{
    public function describe(): string
    {
        return "the car keys to drive";
    }
}

class PublicTransportCard implements Item
{
    public function describe(): string
    {
        return "the public transport card in case the car breaks down";
    }
}