<?php
require 'vendor/autoload.php';
require 'Connection.php';
require 'Functions.php';

try{
$RoomType = $_GET['Type'];
$Min = $_GET['Min'];
$Max = $_GET['Max'];
$Size = $_GET['Size'];
$Capacity = $_GET['Capacity'];
$Rooms = getRooms($RoomType, $Min, $Max, $Size, $Capacity);
foreach($Rooms as $room)
{
    $hotel = $room ->getHotel();
    echo "<br>";
    echo json_encode([
        'ID' => $room -> getRoomID(),
        'Type' => $room ->getRoomType(),
        'Size' => $room ->getSize(),
            'Capacity' => $room->getCapacity(),
            'Price' => $room->getPrice(),
            'Discount' => $room->getDiscountPerc(),
            'Related Hotel' =>$hotel -> getName(),
            'Amenities' =>$room->getAmenities(),
            'Images' =>$room->getImgaesURL(),
        ], JSON_PRETTY_PRINT);
        echo "<br>";
}
$hotels = getRecommendedHotels(2);
foreach($hotels as $Hotel)
{
    echo json_encode([
        'ID' => $Hotel -> getId(),
        'Name' => $Hotel -> getName(),
        'City' => $Hotel -> getCity(),
        'Country' => $Hotel -> getCountry(),
        'StarRating' => $Hotel -> getStarRating(),
        'PriceRange' => $Hotel -> getPriceRange(),
        'ImagesURL' => $Hotel -> getImageURL()
    ], JSON_PRETTY_PRINT);
    echo "<br>";
}
$Array = globalSearch($_GET['Search']);
foreach($Array['Hotels'] as $Hotel)
{
    echo json_encode([
        'ID' => $Hotel -> getId(),
        'Name' => $Hotel -> getName(),
        'City' => $Hotel -> getCity(),
        'Country' => $Hotel -> getCountry(),
        'StarRating' => $Hotel -> getStarRating(),
        'PriceRange' => $Hotel -> getPriceRange(),
        'ImagesURL' => $Hotel -> getImageURL()
    ], JSON_PRETTY_PRINT);
    echo "================================== <br>";
}
foreach($Array['Flights'] as $Flight)
{
    echo json_encode([
        'AirLineName' => $Flight -> getAirLineName(),
        'FlightNumber' => $Flight -> getFlightNumber(),
        'FlightDuration' => $Flight -> getFlightDuration(),
        'DepartureAirport' => $Flight -> getDepartureAirport(),
        'ArrivalAirport' => $Flight -> getArrivalAirport(),
        'ScheduledArrivalTime' => $Flight -> getScheduledArrivalTime()->format('Y-m-d H:i'),
        'ScheduledDepartureTime' => $Flight -> getScheduledDepartureTime()->format('Y-m-d H:i'),
        'AircraftType' => $Flight -> getAircraftType(),
        'Status' => $Flight -> getStatus(),
        'Price' => $Flight -> getPrice(),
        'DCountry' => $Flight -> getDCountry(),
        'DCity' => $Flight -> getDCity(),
        'ACountry' => $Flight -> getACountry(),
        'ACity' => $Flight -> getACity()
    ], JSON_PRETTY_PRINT);
    echo "<br>";
}
if(isset($_GET['Discount']))
{
    $DiscountRooms = getHotDeals();
    if($DiscountRooms == null)
    {
        throw new Exception("No Rooms with Discount Found");
    }
    else
    {
        foreach($DiscountRooms as $room)
        {
            echo json_encode([
                'ID' => $room -> getRoomID(),
                'Type' => $room ->getRoomType(),
                'Size' => $room ->getSize(),
                'Capacity' => $room->getCapacity(),
                'Price' => $room->getPrice(),
                'Discount' => $room->getDiscountPerc(),
                'Related Hotel' =>$room->getHotel()->getName(),
                'Amenities' =>$room->getAmenities(),
                'Images' =>$room->getImgaesURL()
            ], JSON_PRETTY_PRINT);
            echo "<br>";
        }
    }
}
HotelFiltering($_GET['City'], $_GET['MinPrice'], $_GET['MaxPrice'], $_GET['Country'], $_GET['Rating']);
}catch(Exception $e)
{
    echo $e->getMessage();
}