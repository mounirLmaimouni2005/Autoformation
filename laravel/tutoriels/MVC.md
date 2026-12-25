# What is MVC 
 MVC stand of Model View Controller and this consist of 
 arechetectur desing pattren (high levle way to organize code code). 

## Model :
The Model is the MVC layer that manages application data, database operations, and core business rules.

## view :
is a part of mvc that can show code html in broweser after request the request that back from conttroller 

## controller:
The Controller is the MVC layer that handles incoming browser requests, coordinates Models and Services, and returns the response.

## Fat Controller :
A Fat Controller is an anti-pattern where a controller accumulates too much business logic, validation, and data/database operations instead of delegating (that mean this controller dosen't have single resonsablity).


## Thin Controller
A Thin Controller is a design practice where a controller only handles HTTP input/output and delegates validation, business logic, and database operations to Services, Models, or Repositories.


## service 
The Service layer is an MVC extension that encapsulates business logic and coordinates with the Controller and Models.

##  An Architecture Decision Record (ADR)
 is a short text document that captures an important architectural decision along with its context, rationale, and consequences.

 ## Separation of Concerns (SoC) 
 is a design principle that divides a system into distinct sections, where each section handles a single, separate responsibility, making code easier to read, maintain, and modify.