<?php
require 'vendor/autoload.php';
require './Connection.php';
require './Entities/Entities.php';

use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\ORMSetup;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use LDAP\Result;

if(session_status() == PHP_SESSION_NONE)
{
    session_start();
}
$config = ORMSetup::createAttributeMetadataConfiguration([__DIR__ . './Entities.php'],true);
$config->setAutoGenerateProxyClasses(true);
$entityManager = new EntityManager(
    DriverManager::getConnection(
        $connection_parameters, $config
    ),
    $config
);
$Builder = $entityManager -> createQueryBuilder();

// JWT Authorization
function JWT_Authorization($User_Role){     # Tested
    global $decoded;
    global $conn;
    $key = "u8J3k5mX2q9pL7tY4wV6z8N1oR3aQ5cX";
    try
    {
        if(!isset($_COOKIE['jwt']))
        {
            http_response_code(401);
            header("Location: Login.php");
            exit();
        }
    $jwt = $_COOKIE['jwt'];
    $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
    $_SESSION['User_ID'] = $decoded -> data -> id;
    if(session_status() == PHP_SESSION_NONE)
    {
        session_start();
    }
    $_SESSION['role'] = $User_Role;
    }
    catch(ExpiredException $e)
    {
        http_response_code(401);
        header("Location: Login.php");
        exit();
    }
}

# ================================== Hotel Section ==================================

// Hot Deals
function getHotDeals() {        # Tested
    global $entityManager;
    $Room = $entityManager -> createQuery("SELECT r from Room r Where r.DiscountPerc > 10 ")-> getResult();
    return $Room;
}

//Recommended Hotels
function getRecommendedHotels($User_ID) {       # Tested
    global $entityManager;
    $lastSearch = $entityManager -> createQuery("SELECT u.LastSearch FROM User u WHERE u.User_ID = ?1") ->setParameter(1,$User_ID)->getResult();
    $hotel = $entityManager -> createQuery("SELECT h from Hotel h WHERE h.Name LIKE :LastSearch") ->setParameter('LastSearch',isset($Search)?'%'.$lastSearch[0]['LastSearch'].'%':$lastSearch[0]['LastSearch'])->getResult();
    return $hotel;
}

//Main Search
function globalSearch($Search){   # Tested
    global $entityManager;

    $hotels = $entityManager -> createQuery("SELECT h From Hotel h WHERE
     h.Name LIKE :search
     OR h.City LIKE :search
     OR h.Country LIKE :search")
    ->setParameter('search',isset($Search)?"%".$Search."%":$Search)-> getResult();

    $flights = $entityManager -> createQuery("SELECT f From Flight f WHERE 
    f.AirLineName LIKE :search")
    ->setParameter('search',isset($Search)?"%".$Search."%":$Search)-> getResult();

    $Result = [
        'Hotels' => $hotels,
        'Flights' => $flights
    ];

    storeLastSearch($Search); //storing the last search in the user table
    return $Result;
}

function storeLastSearch($Search){      # Tested
    global $entityManager;
    //$user = $entityManager ->getRepository(User::class)->find(isset($_SESSION['User_ID'])?$_SESSION['User_ID']:NULL);  //storing the last search in the user table
    $user = $entityManager ->getRepository(User::class)->find(2);  //storing the last search in the user table
    if(!$user)
    {
        throw new Exception("User not Registered");
    }
    $user -> setLastSearch($Search);
    $entityManager -> persist($user);
    $entityManager -> flush();
}

# Hotels filtering
function HotelFiltering(?string $city = NULL, ?string $min_price = NULL, ?string $max_price = NULL,?string $country = NULL,?string $rating = NULL) {
    global $entityManager;

$query = $entityManager -> createQuery("SELECT h From Hotel h 
    Where h.City = :city
    OR h.PriceRange Between :min and :max
    OR h.Country = :country
    OR h.StarRating Between 0 and :rating")
    ->setParameter('city', $city) //city filter
    ->setParameter('min', $min_price)
    ->setParameter('max', $max_price)
    ->setParameter('Country', $country)
    ->setParameter('rating', $rating);
    $hotel = $query -> getResult();
    return $hotel;
}

# Get Rooms
function getRooms(?string $type = null, ?float $min = null, ?float $max = null, ?string $size = null, ?int $Capacity = null) {  # Tested
    global $entityManager;
    if(!$type && !$min && !$max && !$size && !$Capacity)
    {
        $query = $entityManager -> createQuery("SELECT r From Room r");
        $Result = $query ->getResult();
    }
    else{
    $query = $entityManager -> createQuery("SELECT r From Room r WHERE r.RoomType = :type OR r.Price_per_night between :min AND :max OR r.Capacity = :capacity OR r.Size = :size")
    -> setParameter('type',$type)
    -> setParameter('min',$min)
    -> setParameter('max',$max)
    -> setParameter('capacity',$Capacity)
    ->setParameter('size', $size);
    $Result = $query ->getResult();
    }
    return $Result;
}

function Amenities($Amenities){
    global $conn;

    $Result = $conn -> executeQuery("SELECT * from Rooms WHERE JSON_CONTAINS(amenities, '\"?\"'",[$Amenities]) -> fetchAllAssociative();
    return $Result;
}
# ================================== Flight Destination Search ==================================
function FromDestinationSearch(string $Search){     # Tested
    global $entityManager;
    if($Search){
        $Country = $entityManager -> createQuery("SELECT f.DCountry from Flight f WHERE f.DCountry LIKE :Search") ->setParameter('Search',"%".$Search."%")->getResult();
        $City = $entityManager -> createQuery("SELECT f.DCity, f.DCountry from Flight f WHERE f.DCity LIKE :Search") ->setParameter('Search',"%".$Search."%") ->getResult();
        $DepartureAirport = $entityManager -> createQuery("SELECT f.DepartureAirport, f.DCity, f.DCountry from Flight f WHERE f.DepartureAirport LIKE :Search")->setParameter('Search',"%".$Search."%") ->getResult();
        $ArrayOfDestination = [
            'getCountry' => $Country,
            'getCity' => $City,
            'getDepartureAirport' => $DepartureAirport
        ];
        storeLastSearch($Search);
        return $ArrayOfDestination;
    }
}

function ToDestinationSearch(string $Search){   # Tested
    global $entityManager;
    if($Search == "EveryWhere"){
        $Search = NULL;
    }
        $Country = $entityManager -> createQuery("SELECT f.ACountry from Flight f WHERE f.ACountry LIKE :Search") ->setParameter('Search',isset($Search)?"%".$Search."%":$Search)->getResult();
        $City = $entityManager -> createQuery("SELECT f.ACity, f.ACountry from Flight f WHERE f.ACity LIKE :Search") ->setParameter('Search',isset($Search)?"%".$Search."%":$Search) ->getResult();
        $ArrivalAirport = $entityManager -> createQuery("SELECT f.ArrivalAirport, f.ACountry, f.ACity from Flight f WHERE f.ArrivalAirport LIKE :Search")->setParameter('Search',isset($Search)?"%".$Search."%":$Search) ->getResult();
        $ArrayOfDestination = [
            'getCountry' => $Country,
            'getCity' => $City,
            'getArrivalAirport' => $ArrivalAirport
        ];
        storeLastSearch($Search);
        return $ArrayOfDestination;
}
# =================================================================================

# ================================== Get Flights ==================================

function getFlights(?string $DepartureAirport = null, ?string $ArrivalAirport = null, ?string $DCountry = null, ?string $DCity = null, ?string $ACountry = null, ?string $ACity = null) {   # Tested
    global $entityManager;
    global $Builder;
    $count = 0;
    $Builder = $entityManager ->createQueryBuilder();
    foreach ([$DepartureAirport, $ArrivalAirport, $DCountry, $DCity, $ACountry, $ACity] as $value) {
        if ($value !== null && $value !== '') {
            ++$count;
        }
    }
    if($count < 2)
    {
        echo ("Not Enough Parameters Provided");
    }
    else{
        $ArrayOfFlights = $Builder
        ->select('f')
        ->from('Flight','f')
        ->where($Builder->expr()->like('f.DepartureAirport',':DepartureAirport'))
        ->orWhere($Builder->expr()->like('f.ArrivalAirport',':ArrivalAirport'))
        ->orWhere($Builder->expr()->like('f.DCountry',':DCountry'))
        ->orWhere($Builder->expr()->like('f.ACountry',':ACountry'))
        ->orWhere($Builder->expr()->like('f.DCity',':DCity'))
        ->orWhere($Builder->expr()->like('f.ACity',':ACity'))
        ->setParameter('DCountry',isset($DCountry)?'%'.$DCountry.'%':$DCountry)
        ->setParameter('DCity',isset($DCity)?'%'.$DCity.'%':$DCity)
        ->setParameter('ACountry',isset($ACountry)?'%'.$ACountry.'%':$ACountry)
        ->setParameter('ACity',isset($ACity)?'%'.$ACity.'%':$ACity)
        ->setParameter('DepartureAirport',isset($DepartureAirport)?"%".$DepartureAirport."%":$DepartureAirport)
        ->setParameter('ArrivalAirport',isset($ArrivalAirport)?'%'.$ArrivalAirport.'%':$ArrivalAirport)
        ->getQuery()->getResult();
        return $ArrayOfFlights;
    }
}

function getRecommendedFlights($User_ID) : ?Hotel {
    global $entityManager;
    $query = $entityManager -> createQuery("SELECT u.last_search FROM User u WHERE u.User_ID = ?1") ->setParameter(1,$User_ID);
    $last_search = $query -> getResult();
    $hotel = $entityManager -> createQuery("SELECT h from Hotel h WHERE h.AirLineName LIKE '%:last_search%'") ->setParameter('last_search',isset($$last_search[0]['LastSearch'])?'%'.$last_search[0]['LastSearch'].'%':$last_search[0]['LastSearch'])->getResult();
    return $hotel;
}
# ====================================================================

//select airports and cities and countries with Departure Destination, each city with its related country, each airport with its related city and country
//When select an from Country and arrival country
//When select an arrival airport
//When select an arrival airport
//When select an arrival airport
?>