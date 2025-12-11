<?php
require 'vendor/autoload.php';
require 'Connection.php';
require './Enum/FlightStatus.php';
require './Functions.php';

    $FromSearch = $_GET['FromSearch'];
    $Array = FromDestinationSearch($FromSearch);
    
    foreach($Array['getCountry'] as $row){
        echo "Departure Country ->".$row['DCountry']."\n";
    }
    foreach($Array['getCity'] as $row){
        echo "Departure City ->".$row['DCity'].", Related Country ->".$row['DCountry']."\n"."\n";
    }
    foreach($Array['getDepartureAirport'] as $row){
        echo "Departure Airport ->".$row['DepartureAirport'].", Related Country ->".$row['DCountry'].", Related City ->".$row['DCity']."\n"."\n";
    }
    $ToSearch = $_GET['ToSearch'];
    $Array = ToDestinationSearch($ToSearch);
    foreach($Array['getCountry'] as $row){
        echo "Arrival Country ->".$row['ACountry']."\n";
    }
    foreach($Array['getCity'] as $row){
        echo "Arrival City ->".$row['ACity'].", Related Country ->".$row['ACountry']."\n";
    }
    foreach($Array['getArrivalAirport'] as $row){
        echo "Arrival Airport ->".$row['ArrivalAirport'].", Related Country ->".$row['ACountry'].", Related City ->".$row['ACity']."\n"."\n";
    }
    
    $Flights = getFlights($_GET['DepartureAirport'], $_GET['ArrivalAirport'], $_GET['DCountry'],$_GET['DCity'],$_GET['ACountry'],$_GET['ACity']);
    foreach($Flights as $Flight){
        echo "AirLine Name :". $Flight->getAirLineName()."\n";
        echo "FlightNumber:". $Flight->getFlightNumber()."\n";
        echo "FlightDuration:". $Flight->getFlightDuration()."\n";
        echo "DepartureAirport :". $Flight->getDepartureAirport()."\n";
        echo "ArrivalAirport :". $Flight->getArrivalAirport()."\n";
        echo "ScheduledArrivalTime :". $Flight->getScheduledArrivalTime()->format('Y-m-d H:i')."\n";
        echo "ScheduledDepartureTime :". $Flight->getScheduledDepartureTime()->format('Y-m-d H:i')."\n";
        echo "AircraftType :". $Flight->getAircraftType()."\n";
        echo "Status:". $Flight->getStatus()."\n";
        echo "Price:". $Flight->getPrice()."\n";
        echo "Departure Country:". $Flight->getDCountry()."\n";
        echo "Departure City:". $Flight->getDCity()."\n";
        echo "Arrival Country :". $Flight->getACountry()."\n";
        echo "Arrival City:". $Flight->getACity()."\n";
        echo "----------------------------------------<br>\n";
    }
