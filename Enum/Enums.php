<?php
require './AirResrvation/vendor/autoload.php';

enum Status :int
{
    case PENDING = 0;
    case DONE = 1;
    case CANCELLED = 2;

    public function getStatus() :string
    {
        return match ($this) {
            self::PENDING  => 'Pending',
            self::CANCELLED => 'Cancelled',
            self::DONE => 'Done'
        };
    }
}

enum SeatClass :int
{
    case ECONOMY = 0;
    case BUSINESS = 1;
    case FIRST = 2;

    public function getSeat()
    {
        return match ($this) {
            self::BUSINESS => 'Business',
            self::ECONOMY => 'ECONOMY',
            self::FIRST => 'FirstClass'
        };
    }
}