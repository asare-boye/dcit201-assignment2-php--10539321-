Name: Nana Akua Agyeibea Asare-Boye
Student ID: 10539321
Repository Link: https://github.com/asare-boye/dcit201-assignment2-php--10539321-


Q1 - ENCAPSULATION

How to run the code:
a. Open a new terminal, then right click the folder name (ie. q1-encapsulation) and choose 'Open in Integrated Terminsl.
b. Type the following command in the terminal;
php index.php
c. Press Enter.

Terminal Output:
Testing StudentRecord
Student Record Created: Ak Addy (ID: 10939361)


This is a valid score:
bool(true)
bool(true)
bool(true)

This is an invalid score:
bool(false)
bool(false)
bool(false)

The number of courses taken is 3
The student's average score is 64.27
The Grade for DCIT 417 is A
The Grade for DCIT 105 is F
The Grade for DCIT 201 is N/A
The Grade for ECONS 111 is N/A
Testing Encapsulation:
Attempting to access private data.
Cannot access private property StudentRecord::$scores
Invalid Student ID.
Cannot modify readonly property StudentRecord::$studentId

Answers: 
1. a.Private is used to control the visibility and accessibility of the property. Only methods of the same class have the access to it.
b. Readonly controls the editability of a property. Once initialized, it is unedittable.

2. a. $studentId is public readonly because the ID of a student is a constant and the main identity marker of a student. StudentId may be needed for severral things such as Transcript Preparation etc. however it does not need to be modified. Therefore readonly works perfectly as it makes accessibility easy without and complications whiles preventing any changes.
b. $scores is private this is sensitive data that should be accessible to outside its scope of use. Private helps to prevent external code for have access or and editable control by unauthorized users.


Q2 - INHERITANCE

How to run the code:
a. Open a new terminal, then right click the folder name (ie. q2-inheritance) and choose 'Open in Integrated Terminsl.
b. Type the following command in the terminal;
php index.php
c. Press Enter.

Terminal Output
Campus Tuck Shop 
Frozen Chicken Wings (FF-043) - GHS 55.00
This food item expires on 2027-02-02
Is this item expired on 2026-12-26? No

Aisha Bottled Shito (CF-001) - GHS 40.00
This food item expires on 2026-10-20
Is this item expired on 2026-12-26? Yes

Huawei Smartwatch (ED-002) - GHS 350.00
 There is 24 months of warranty left on this item.

Sony Xperia (ESP-332) - GHS 1200.00
 There is 18 months of warranty left on this item.
There storage is 32GB

 Phone after 33% discount would cost Sony Xperia (ESP-332) - GHS 804.00
 There is 18 months of warranty left on this item.
There storage is 32GB
Running Tests 
Is SmartPhone an instance of Product? Yes
The Parent Class of SmartPhone is ElectronicItem
The Parent Class of ElectronicItem is Product

Answers:
1.a Due to $name being declared as protected on Product Class, Product and its subclasses has access to $name. However, due to $SKU being declared as private in Product strictly limits its accessibility to only Product Class.

2. PHP Fatal error:  Cannot override final method Product::getSKU() in C:\Users\agyei_pnf0n0p\.vscode-shared\dcit201-assignment2-php--10539321\dcit201-assignment2-php--10539321-\q2-inheritance\FoodItem.php on line 31
Stack trace:
#0 {main}
Reason: getSKU() was marked with the final keyword in Product. Therefore, no child or sub classes can modify or override it.

Q3 - POLYMORPHISM

How to run the code:
a. Open a new terminal, then right click the folder name (ie. q3-polymorphism) and choose 'Open in Integrated Terminsl.
b. Type the following command in the terminal;
php index.php
c. Press Enter.


Terminal Output:

Polymorphism TestsPayment Method: Telecel Mobile Money (0204055123) 
Amount: GHS 4500.00 
Fee: GHS 45.00 
Total: GHS 4545.00
Payment Method: Card Number ends with 1768       
Amount: GHS 4500.00 
Fee: GHS 112.50 
Total: GHS 4612.50
Payment Method: Cash                             
Amount: GHS 4500.00 
Fee: GHS 0.00 
Total: GHS 4500.00
Payment Method: Bank Transfer to FNB             
Amount: GHS 4500.00 
Fee: GHS 3.50 
Total: GHS 4503.50

Total of all transactional fees is GHS 161.00

Invalid Mobile Money Number: Your phone number must be 10 digits and start with a 0.

Answers:
checkout() 

1. Adding a new payment type such as GiftVoucher, you only need to implement the parent class PaymentMethod in the subclass and define its own()getFee and getName() methods. No other classes be it parent or child classes need to be modified.

2. Due to checkout() relying on each subclass to know how to report its name and calculate fee because of the PaymentMethod interface. Through polymorphism, PHP looks at the object passed at runtime and runs the specific logic without using any other conditional statements.

Q4 - ABSTRACTION

How to run the code:
a. Open a new terminal, then right click the folder name (ie. q4-abstraction) and choose 'Open in Integrated Terminsl.
b. Type the following command in the terminal;
php index.php
c. Press Enter.

Terminal Output:
CSV Output
Student ID,Name,Lab 1,Lab 2
11110000,Hulk Hogan,13,18
22200088,Jake Perelta,16,20
12349876,Amy Santiago,9,11
Total Records: 3 | Generated on 2026-12-17

Markdown Output
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 |
| --- | --- | --- | --- |
| 11110000 | Hulk Hogan | 13 | 18 |
| 22200088 | Jake Perelta | 16 | 20 |
| 12349876 | Amy Santiago | 9 | 11 |

*Total Records: 3 | Generated on 2026-12-17*

CSV report is saved to C:\Users\agyei_pnf0n0p\.vscode-shared\dcit201-assignment2-php--10539321\dcit201-assignment2-php--10539321-\q4-abstraction/output/lab_scores.csv
Markdown report is saved to C:\Users\agyei_pnf0n0p\.vscode-shared\dcit201-assignment2-php--10539321\dcit201-assignment2-php--10539321-\q4-abstraction/output/lab_scores.md
Instantiating Abstract Class Error: Cannot instantiate abstract class ReportExporter

Answers:
()export is makerd final so no subclasses can skip the building of a report with a header, footer and rows. Whiles formatHeader() and formatFooter() are abstract because ReportExporter is unable to know each class's specific formatting rules. It uses fixed subclasses such as CsvExporter to provide those formatting rules.

a. Interface: It is used to only define functionality and not its implementation. They are purely templates. eg. export() and  getFileExtension() are relied on by external functions such as saveReport() not specifying its implementation.
b. Traits: This allows you to share traits across inheritance hierachies. Timestampable provides traits to stamp() that can be plugged into ReportExporter.
c. Abstract Class: This serves as a shared building foundation for all report exporters. eg. ReportExporter provides common states such as $title which leaving formatting details to the subclasses.


AI USE DECLARATION
AI was used in understanding Error messages, built-in functions and methods in better. In was also used in helping resolving challenges concerning committing and pushing to GitHub.
