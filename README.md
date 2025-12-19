# Project Title: Pokemon-Trading-Website

# Author: Bigal, Carl Michael C.

# Program: BSIT 3-1

# Project Description: 
    This project is a web-based platform that allows users to trade Pokémon online. It provides a user-friendly interface for viewing Pokémon, managing trades, and tracking trade history. The platform is designed to facilitate Pokémon trades between registered trainers in a secure and organized way.

# Features:
    User Registration and Authentication    : Registration and login system for trainers.
    Pokémon Viewing and Filtering           : Trainers can view Pokémon cards and filter them by type.
    Trade System                            : Enables users to initiate and manage trades, with a history of completed trades.
    Trainer Leaderboard                     : A personalized leaderboard to view trading ranking.
    Pokédex Integration                     : Includes data for Generation 1 to 9 Pokémon, including images, abilities, and evolutions.
    Notifications                           : Alerts trainers when a trade offer is received, accepted, or declined.
    Security Features                       : Access control and encryption to protect sensitive data.

# Technologies Used:
    Backend     : PHP
    Frontend    : HTML, CSS, JavaScript, Blade (for templating)
    Database    : MySQL for storing user, Pokémon, and trade data
    Framework   : Laravel 11
    Tools       : Visual Studio Code, Laragon (development environment)

# Installation:

# Step 1:
    Extract The pokemon-trading-website zip file

# Step 2:
    Find and Open the extracted folder on your IDE

# Step 3:
    Set up .env file database password based on the password of your root account

# Step 4:
    Migrate the database by opening a new terminal in your ide
    Type the command "php artisan migrate"

    or 

    Use the SQL statements to create the database 

# Step 5:
    Populate the database using database seeder
    Type the command "php artisan db:seed"

# Step 6
    Type the command "php artisan serve" to run the project server. 
    After that open new terminal in your IDE and type the command "npm run dev" to see the design of the website
    
    Then ctrl + click the link provided [http://127.0.0.1:8000] 

    Happy Trading!!! Good luck trainers!!!
