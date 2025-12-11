<?php

enum FlightStatus: int
{
    case ONTIME = 0;
    case CANCELLED = 1;
    case DELAYED = 2;
    case SCHEDULED = 3;
    
    public function getStatus() :string
    {
        return match ($this) {
            self::ONTIME  => 'OnTime',
            self::CANCELLED => 'Cancelled',
            self::DELAYED => 'Delayed',
            self::SCHEDULED => 'Scheduled'
        };
    }
    public function getCase($case)
    {
        return match ($this) {
            0 => self::ONTIME,
            1 => self::CANCELLED,
            2 => self::DELAYED,
            3 => self::SCHEDULED
        };
    }
}