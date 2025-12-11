<?php
require './vendor/autoload.php';

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\ManyToOne;
use Doctrine\ORM\Mapping\OneToMany;
use Doctrine\ORM\Mapping\OneToOne;
use Doctrine\ORM\Mapping\Table;
use function PHPSTORM_META\type;
use App\Enum\FlightStatus;
#[Entity]
#[Table('Users')]
class User{
    #[Id]
    #[Column,GeneratedValue]
    private int $User_ID;
    #[Column]
    private string $Email;
    #[Column]
    private string $Password;
    #[Column]
    private string $Username;
    #[Column]
    private string $Phone_number;
    #[Column(type: Types::JSON)]
    private string $LastSearch;
    #[Column()]
    private string $Role;

    public function getId()
    {
        return $this -> User_ID;
    }
    public function setID(int $User_ID)
    {
        $this -> User_ID = $User_ID;
        return $this;
    }
    public function getEmail()
    {
        return $this -> Email;
    }
    public function setEmail(string $Email)
    {
        $this -> Email = $Email;
        return $this;
    }
    public function getPassword()
    {
        return $this -> Password;
    }
    public function setPassword(string $Password)
    {
        $this -> Password = $Password;
        return $this;
    }
    public function getUsername()
    {
        return $this -> Username;
    }
    public function setUsername(string $Username)
    {
        $this -> Username = $Username;
        return $this;
    }
    public function getPhone_num()
    {
        return $this -> Phone_number;
    }
    public function setPhone_num(string $Phone_number)
    {
        $this -> Phone_number = $Phone_number;
        return $this;
    }
    public function getRole()
    {
        return $this -> Role;
    }
    public function setRole(string $Role)
    {
        $this -> Role = $Role;
        return $this;
    }
    public function getLastSearch()
    {
        return $this -> LastSearch;
    }
    public function setLastSearch(string $LastSearch)
    {
        $this -> LastSearch = $LastSearch;
        return $this;
    }
}

#[Entity]
#[Table('Hotels')]
class Hotel{

    #[Id]
    #[GeneratedValue]
    #[Column(type:"integer")]
    private int $id;

    #[Column]
    private string $Name;

    #[Column]
    private string $Address;

    #[Column]
    private string $ContactNumber;

    #[Column]
    private string $City;

    #[Column()]
    private string $Country;

    #[Column()]
    private string $PriceRange;

    #[Column()]
    private string $ImageURL;

    #[Column(type: Types::DECIMAL,precision:10,scale:2)]
    private float $StarRating;

    #[OneToMany(targetEntity:Room::class, mappedBy:'Hotel')]
    private Collection $Rooms;

    public function __construct() {
        $this->Rooms = new ArrayCollection();
    }

    public function getId()
    {
        return $this -> id;
    }

    public function setID(int $Hotel_ID)
    {
        $this -> id = $Hotel_ID;
        return $this;
    }
    
    public function getName()
    {
        return $this -> Name;
    }

    public function setName(string $Name)
    {
        $this -> Name = $Name;
        return $this;
    }

    public function getAddress()
    {
        return $this -> Address;
    }

    public function setAddress(string $Address)
    {
        $this -> Address = $Address;
        return $this;
    }

    public function getContactNumber()
    {
        return $this -> ContactNumber;
    }

    public function setContactNumber(string $ContactNumber)
    {
        $this -> ContactNumber = $ContactNumber;
        return $this;
    }

    public function getStarRating()
    {
        return $this -> StarRating;
    }

    public function setStarRating(string $StarRating)
    {
        $this -> StarRating = $StarRating;
        return $this;
    }

    public function getCity()
    {
        return $this -> City;
    }

    public function setCity(string $City)
    {
        $this -> City = $City;
        return $this;
    }

    public function getCountry()
    {
        return $this -> Country;
    }

    public function setCountry(string $Country)
    {
        $this -> Country = $Country;
        return $this;
    }

    public function getPriceRange()
    {
        return $this -> PriceRange;
    }

    public function setPriceRange(string $PriceRange)
    {
        $this -> PriceRange = $PriceRange;
        return $this;
    }

    public function getImageURL()
    {
        return $this -> ImageURL;
    }

    public function setImageURL(string $ImageURL)
    {
        $this -> ImageURL = $ImageURL;
        return $this;
    }

    public function getRooms()
    {
        return $this ->Rooms;
    }

    public function addRoom(Room $room)
    {
        $room -> setHotel($this);

        $this -> Rooms->add($room);

        return $this;
    }
}

#[Entity]
#[Table('Rooms')]
class Room
{
    #[Id]
    #[Column(type:'integer')]
    #[GeneratedValue]
    private int $id;

    #[Column(type: Types::JSON)]
    private string $imagesURL; //JSON

    #[Column()]
    private string $RoomType;

    #[Column()]
    private string $Size;

    #[Column(type: Types::DECIMAL,precision:10,scale:2)]
    private float $PricePerNight;

    #[Column(type:Types::JSON)]
    private string $Amenities; //JSON

    #[Column(type: Types::DECIMAL,precision:10,scale:2)]
    private float $DiscountPerc;

    #[Column()]
    private int $Capacity;


    #[ManyToOne(targetEntity: Hotel::class, inversedBy:'Rooms')]
    private $Hotel;

    #[OneToMany(targetEntity: RoomResrvation::class, mappedBy:'Rooms')]
    private $RoomResrvation;

    public function getRoomID(): int
    {
        return $this->id;
    }

    public function setRoomID(int $Room_ID): self
    {
        $this->id = $Room_ID;
        return $this;
    }

    public function getRoomResrvation()
    {
        return $this-> RoomResrvation;
    }

    public function setRoomResrvation(RoomResrvation $room_resrvation)
    {
        $this -> RoomResrvation = $room_resrvation;
        return $this;
    }

    public function getCapacity()
    {
        return $this -> Capacity;
    }

    public function setCapacity(int $capacity)
    {
        $this -> Capacity = $capacity;
        return $this;
    }

    public function getImgaesURL(): string
    {
        return $this->imagesURL;
    }

    public function setImgaesURL(string $imgaesURL): self
    {
        $this->imagesURL = $imgaesURL;
        return $this;
    }

    public function getRoomType(): string
    {
        return $this->RoomType;
    }

    public function setRoomType(string $RoomType): self
    {
        $this->RoomType = $RoomType;
        return $this;
    }

    public function getSize(): string
    {
        return $this->Size;
    }

    public function setSize(string $size): self
    {
        $this->Size = $size;
        return $this;
    }

    public function getPrice(): float
    {
        return $this-> PricePerNight;
    }

    public function setPrice(float $Price): self
    {
        $this-> PricePerNight = $Price;
        return $this;
    }

    public function getAmenities(): string
    {
        return $this->Amenities;
    }

    public function setAmenities(string $Amenities): self
    {
        $this->Amenities = $Amenities;
        return $this;
    }

    public function getDiscountPerc(): float
    {
        return $this->DiscountPerc;
    }

    public function setDiscountPerc(float $DiscountPerc): self
    {
        $this->DiscountPerc = $DiscountPerc;
        return $this;
    }
    public function getHotel() : Hotel
    {
        return $this -> Hotel;
    }
    public function setHotel(Hotel $Hotel) : Room
    {
        $this -> Hotel = $Hotel;
        return $this;
    }
}

#[Entity]
#[Table('Flight')]
class Flight{
    #[Id]
    #[Column]
    #[GeneratedValue]
    private int $id;
    #[Column()]
    private string $AirLineName;
    #[Column()]
    private string $FlightNumber;
    #[Column()]
    private string $DepartureAirport; //Origin
    #[Column()]
    private string $ArrivalAirport; //Destination
    #[Column()]
    private \DateTime $ScheduledDepartureTime;
    #[Column()]
    private \DateTime $ScheduledArrivalTime;
    #[Column(type:Types::DECIMAL,precision:10,scale:2)]
    private float $FlightDuration;
    #[Column()]
    private string $AircraftType;
    #[Column(type: Types::INTEGER)]
    private int $Status;
    #[Column(type:Types::DECIMAL,precision:10,scale:2)]
    private float $Price;
    #[Column()]
    private string $DCountry;
    #[Column()]
    private string $DCity;
    #[Column()]
    private string $ACountry;
    #[Column()]
    private string $ACity;

    public function getAirLineName(): string
    {
        return $this->AirLineName;
    }
    
    public function getID(): string
    {
        return $this->id;
    }

    public function setAirLineName(string $AirLineName): self
    {
        $this->AirLineName = $AirLineName;
        return $this;
    }

    public function getPrice()
    {
        return $this->Price;
    }

    public function setPrice($Price)
    {
        $this -> Price = $Price;
        return $this;
    }
    
    public function getDCountry()
    {
        return $this->DCountry;
    }

    public function setDCountry($Country)
    {
        $this -> DCountry = $Country;
        return $this;
    }

    public function getACountry()
    {
        return $this->ACountry;
    }

    public function setACountry($Country)
    {
        $this -> ACountry = $Country;
        return $this;
    }

    public function getDCity()
    {
        return $this->DCity;
    }

    public function setDCity($City)
    {
        $this -> DCity = $City;
        return $this;
    }

    public function getACity()
    {
        return $this->ACity;
    }

    public function setACity($City)
    {
        $this -> ACity = $City;
        return $this;
    }

    public function getFlightNumber(): string
    {
        return $this->FlightNumber;
    }

    public function setFlightNumber(string $FlightNumber): self
    {
        $this->FlightNumber = $FlightNumber;
        return $this;
    }

    public function getDepartureAirport(): string
    {
        return $this->DepartureAirport;
    }

    public function setDepartureAirport(string $DepartureAirport): self
    {
        $this->DepartureAirport = $DepartureAirport;
        return $this;
    }

    public function getArrivalAirport(): string
    {
        return $this->ArrivalAirport;
    }

    public function setArrivalAirport(string $ArrivalAirport): self
    {
        $this->ArrivalAirport = $ArrivalAirport;
        return $this;
    }

    public function getScheduledDepartureTime(): \DateTime
    {
        return $this->ScheduledDepartureTime;
    }

    public function setScheduledDepartureTime(\DateTime $ScheduledDepartureTime): self
    {
        $this->ScheduledDepartureTime = $ScheduledDepartureTime;
        return $this;
    }

    public function getScheduledArrivalTime(): \DateTime
    {
        return $this->ScheduledArrivalTime;
    }

    public function setScheduledArrivalTime( $ScheduledArrivalTime): self
    {
        $this->ScheduledArrivalTime = $ScheduledArrivalTime;
        return $this;
    }

    public function getFlightDuration(): float
    {
        return $this->FlightDuration;
    }

    public function setFlightDuration(float $FlightDuration): self
    {
        $this->FlightDuration = $FlightDuration;
        return $this;
    }

    public function getAircraftType(): string
    {
        return $this->AircraftType;
    }

    public function setAircraftType(string $AircraftType): self
    {
        $this->AircraftType = $AircraftType;
        return $this;
    }

    public function getStatus(): int
    {
        return $this->Status;
    }

    public function setStatus(int $status): self
    {
        $this->Status = $status;
        return $this;
    }
}

#[Entity]
#[Table('RoomResrvation')]
class RoomResrvation{
    #[Id]
    #[Column,GeneratedValue]
    private int $BookingID;
    #[Column()]
    private int $Hotel_ID;
    #[Column()]
    private int $Room_ID;
    #[Column()]
    private string $Room_type;
    #[Column()]
    private int $NumberOfRooms;
    #[Column(type: 'datetime')]
    private \DateTime $CheckInDate;
    #[Column(type: 'datetime')]
    private \DateTime $CheckOutDate;
    #[Column()]
    private string $SpecialRequests;
    #[Column(type: Types::DECIMAL, precision:10,scale:2)]
    private float $TotalPrice;
    #[ManyToOne(targetEntity: Room::class ,inversedBy:'RoomResrvation')]
    private $Room;
    #[OneToOne(targetEntity: Booking::class, inversedBy:'RoomResrvation')]
    private $Booking;
}

#[Entity]
#[Table('FlightResrvation')]
class FlightResrvation{
    #[Column, GeneratedValue]
    private int $BookingID;
    #[Column]
    private int $Flight_ID;
    #[Column]
    private SeatClass $SeatClass;
    #[Column]
    private string $SeatNumber;
    #[Column]
    private string $DepartureDate;
    #[Column]
    private string $ArrivalDate;
    #[Column]
    private string $BaggageAllowance;
    #[Column]
    private string $MealPreference;
    #[OneToOne(targetEntity: Booking::class, inversedBy:'FlightReservation')]
    private $Booking;
}

#[Entity]
#[Table('Booking')]
class Booking{
    #[Column()]
    private int $BookingID;
    #[Column()]
    private int $User_ID;
    #[Column()]
    private string $BookingType;
    #[Column()]
    private \DateTime $BookingDate;
    #[Column()]
    private Status $Status; 
    
    #[OneToOne(targetEntity: RoomResrvation::class, inversedBy:'Booking')]
    private $RoomResrvation;

    #[OneToOne(targetEntity: FlightResrvation::class, inversedBy:'Booking')]
    private $FlightResrvation;
}