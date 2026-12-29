# DCIT 201 Assignment 2 – PHP Object-Oriented Programming

Full Name: Tsakele-Larsey Perez Nii Nai  
Student ID: 22444581

GitHub Repository: https://github.com/perez-larsey/dcit201-assignment2-php-22444581


---

# Question 1: Encapsulation – Student Academic Record

## Description

This question demonstrates encapsulation by implementing a `StudentRecord` class that manages a student's academic information.

The class stores student scores in a private array and provides public methods to add scores, retrieve scores, calculate averages, and determine grades.

## Implementation

- The `$scores` property is private to prevent direct access from outside the class.
- The `$studentId` property is public and readonly, meaning it can be accessed but cannot be modified after initialization.
- The student's name can be updated using the `setName()` method.
- The `addScore()` method validates course codes, ensures scores are between 0 and 100, and prevents duplicate course entries.
- The `getAverage()` method calculates the average score.
- The `getGrade()` method determines the grade based on the score.

## Why is `$scores` private?

The scores are private to protect the student's academic information from unauthorized modification. They can only be accessed or modified through the methods provided by the class.

## Why is `$studentId` public readonly?

The student ID is public readonly because other parts of the program need to access it, but it should not change after the object is created. This protects the student's identity from accidental modification.

## How to Run

Open the terminal in the `q1-encapsulation` folder and run:

```bash
php index.php
```

## Program Output

```text
STUDENT ACADEMIC RECORD
------------------------
Student ID: 22444581
Student Name: Perez Tsakele

ADDING SCORES
bool(true)
bool(true)
bool(true)
bool(true)

TESTING INVALID ENTRIES
Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)

ACADEMIC SUMMARY
Number of courses: 4
DCIT 201 Score: 85
Average Score: 70.25

COURSE GRADES
DCIT 201: A
DCIT 203: B+
MATH 121: C+
STAT 111: D
DCIT 205: N/A

TESTING EMPTY NAME
Error: Name cannot be empty.

TESTING PRIVATE SCORES
Error: Cannot access private scores from outside the class.

TESTING READONLY STUDENT ID
Error: Cannot modify readonly student ID.
```

---

# Question 2: Inheritance – Campus Shop Products

## Description

This question demonstrates inheritance by creating a product management system for a campus shop.

A parent class called `Product` contains common product information and methods. Other classes inherit from it to represent different types of products.

## Inheritance Structure

- `Product` – The parent class containing common properties and methods.
- `FoodItem` – Extends `Product` and includes an expiry date and an `isExpired()` method.
- `ElectronicItem` – Extends `Product` and includes warranty information.
- `SmartPhone` – Extends `ElectronicItem` and adds storage capacity.

## Why is `$name` protected while `$sku` is private?

The `$name` property is protected because subclasses need access to it when extending product information.

The `$sku` property is private because it should only be accessed within the `Product` class. Subclasses use the public `getSku()` method to retrieve it.

## Why is `getSku()` final?

The `getSku()` method is final to prevent subclasses from overriding it. This ensures that the method consistently retrieves the product's SKU.

The `getSummary()` method can be overridden by subclasses so they can include additional information specific to their product types.

## Testing

The program tests:
- Creating different types of products.
- Displaying product information.
- Checking whether food items have expired.
- Applying a discount to a smartphone.
- Checking inheritance relationships using `instanceof` and `get_parent_class()`.

## How to Run

Open the terminal in the `q2-inheritance` folder and run:

```bash
php index.php
```

## Program Output

```text
CAMPUS SHOP PRODUCTS
----------------------

FOOD ITEMS
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15
Milk 1L (FD-002) - GHS 25.00 | Expiry Date: 2027-06-20

ELECTRONICS
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months

SMARTPHONE
Samsung Galaxy S25 (SP-001) - GHS 6,500.00 | Warranty: 12 months | Storage: 256GB

EXPIRY CHECK
Jasmine Rice expired: bool(true)
Milk expired: bool(false)

SMARTPHONE DISCOUNT
Before discount:
Samsung Galaxy S25 (SP-001) - GHS 6,500.00 | Warranty: 12 months | Storage: 256GB
After 10% discount:
Samsung Galaxy S25 (SP-001) - GHS 5,850.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE TEST
Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
```

---

# Question 3: Polymorphism – Checkout Payment Methods

## Description

This question demonstrates polymorphism by implementing different payment methods for a campus shop checkout system.

An interface called `PaymentMethod` defines the methods that all payment classes must implement.

## Implementation

The `PaymentMethod` interface contains:

- `getName()` – Returns the name of the payment method.
- `getFee()` – Returns the transaction fee.

The following classes implement the interface:

- `MobileMoney` – Calculates a 1% transaction fee.
- `CardPayment` – Calculates a 2.5% transaction fee.
- `CashPayment` – Has no transaction fee.
- `BankTransfer` – Charges a flat fee of GHS 3


## AI use

Yes, I used an AI tool: Claude, an AI assistant made by Anthropic. I used it to:

- give skeletons before i started coding,
- explain compiler errors and help me fix problems running the programs in my editor and terminal,
- assisted in writing the README because i have diffivulties writing it.

I compiled and ran every program myself, and I checked the outputs against the requirements before submitting.
