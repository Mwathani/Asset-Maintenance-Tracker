*****        LARAVEL FRAMEWORK        ******

>>> It offers the following features -> dependency injection, expressive db abstraction layer, queues, & scheduled jobs, unit & integration testing etc.

# Why Laravel? 
>>> It's a progressive framework that can be used for full-stack tasks.
>>> It's ideal framework for AI assisted development using tools like Cursor and Claude Code (Check out on agentic development for more about this).


# CREATING A LARAVEL APPLICATION
>>> Getting started using the Claude Code & OpenCode

# Installing PHP & the Laravel Installer 
>>> PHP
>>> Composer
>>> Laravel Installer & 
>>> Either Node & NPM or Bun

# CREATING AN APPLICATION 
>>> Laravel new < name of your app >
>>> cd < name of your app >
>>> npm install && npm run build
>>> composer run dev


# INITIAL CONFIGURATION
>>> Config (directory) -> contains all the configurations files of the application.

# Environment Based Configuration
>>> .env file 

# Database & Migrations
>>> By default the application created is connected to the sqlite db in the << .env configuration file >>

# NOTE
>>> If you want to change the database driver such as MySQL or PostgreSQL, udpate the .env configuration file.
>>> php artisan migrate (Makes the database changes updated)

# Installation using Herd
>>> It's a blazing fast,native laravel and PHP development env for MacOS & Windows.

# IDE Support
>>> You can use any preferable code editor, VS Code or Cursor combined with official Laravel VS Code Extension

# Laravel & AI (Note)
>>> (Laravel Boost) -> A powerful tool that bridges the gap between AI coding agents & Laravel applications.

# Installing Laravel Boost
>>> It can be installed in Laravel 10,11,12 & 13 appilcations running PHP 8.1 or higher.
>>> Composer require laravel/boost --dev
>>> php artisan boot:install 

# Adding Custom AI Guidelines
>>> Add .blade.php or .md files to your application's .ai/guidelines/* directory
>>> The files will be updated automatically when you run < boost:install >



************* UNDERSTANDING HOW LARAVEL WORKS *********
# Request Lifecycle
   # public/index.php file
     -> This is the entry point for all requests to a Laravel application.
     -> All requests are directed here by your web server (Apache/ Nginx) config.

   # HTTP / Console Kernels
     -> The HTTP kernel defines an array of bootstrappers that will be run before the request is executed.

     -> (NOTE) The method signature for the HTTP Request ---> HTTP Response.
   
   # Service Providers (NOTE)
    -> Responsible for loading all of the frameworks's various components, such as the database, validation, queue, and routing components.
    <<<< The process for the above >>>>
    1. Iterate thro' the list of providers & instantiate each of them.
    2. Register method is called on all of the providers
    3. The boot method is called once the instantiation is completed on each provider.
    
 
   # Routing 
   -> The Request will be handled off to the router for dispatching if all the processes in Service Providers above is completed on successfully.
   -> The router will dispatch the request to a route or controller, as well as run any route specific middleware.
   -> (NOTE) Middleware -> provide a convenient mechanism for filtering or examining HTTP requests entering your application.




   ************ CONFIGURATION ************
   >>> All laravel configurations are stored in the config directory.
   # The < about > command
   >>>Displays the overview of application configuration
   Using the command: php artisan about.

   # Environment Configuration
   >>> Laravel utilizes the DotEnv PHP library.
   >>> Found in the directory of < .env.example > file.
   >>> Changes made on the .env.example file are automatically copied to the .env file.


   # Environment File Security
   >>> .env file -> Should not be committed to your application's source control.


   ********** DIRECTORY STRUCTURE *********
   # The Root Directory
   # The App Directory
   >>> Contains almost all the classes for laravel application.
   
   # The Bootstrap Directory
   >>> Contains the < app.php > file which bootstraps the framework.

   # The Config Directory
   >>> Contains all the configurations files for laravel applications.

   # The Database Directory
   >>> Contains the database migrations, model,factories and seeds.

   # The Public Directory
   >>> Contains the < index.php > file which is the entry point for all requests entering your application & configures autoloading.
   >>> It also houses assets suchs as images,JS & CSS

   # The Resources Directory (NOTE)
   >>> Contains the < views > & uncompiled assets such as CSS or JS

   # The Routes Directory
   >>> Contains all the routes definition for laravel application.

   # The Storage Directory
   

