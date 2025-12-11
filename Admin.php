<?php
require './vendor/autoload.php';
require './Connection.php';
require './Functions.php';
require './Enum/FlightStatus.php';
$entityManager ->getConnection()->beginTransaction();
try{
$Hotel = (new Hotel())
 ->setName($_POST['Name'])
 ->setCity($_POST['City'])
 ->setContactNumber($_POST['ContactNumber'])
 ->setCountry($_POST['Country'])
 ->setAddress($_POST['Address'])
 ->setImageURL($_POST['ImageURL'])
 ->setPriceRange($_POST['PriceRange'])
 ->setStarRating($_POST['StarRating']);
$entityManager -> persist($Hotel);

$Rooms = $_POST['room'];

foreach($Rooms as $R ){
    $Room = (new Room())
    ->setImgaesURL($R['imagesURL'])
    ->setRoomType($R['RoomType'])
    ->setSize($R['Size'])
    ->setprice($R['Price'])
    ->setAmenities(json_encode($R['Amenities'])) // Assuming Amenities is an array
    ->setDiscountPerc($R['Discount'])
    ->setCapacity($R['Capacity'])
    ->setHotel($Hotel);

    $Hotel ->addRoom($Room);
    $entityManager ->persist($Room);
}
$entityManager ->flush();
$entityManager ->getConnection() ->commit();
http_response_code(200);
}catch(Exception $e){
    http_response_code(400);
    $entityManager ->getConnection() ->rollBack();
    echo $e->getMessage();
}

try{
$flight = (new Flight) 
->setAirLineName($_POST['AirLineName'])
->setFlightNumber($_POST['FlightNumber'])
->setDepartureAirport($_POST['DepartureAirport'])
->setArrivalAirport($_POST['ArrivalAirport'])
->setScheduledArrivalTime(new \DateTime($_POST['ScheduledArrivalTime']))
->setScheduledDepartureTime(new \DateTime($_POST['ScheduledDepartureTime']))
->setFlightDuration($_POST['FlightDuration'])
->setAircraftType($_POST['AircraftType'])
->setStatus($_POST['Status'])
->setPrice($_POST['Price'])
->setDCity($_POST['DCity'])
->setACity($_POST['ACity'])
->setACountry($_POST['ACountry'])
->setDCountry($_POST['DCountry']);
$entityManager->persist($flight);
$entityManager->flush();

echo "Flight Added!";
}
catch(Exception $e)
{
echo $e->getMessage();
}
