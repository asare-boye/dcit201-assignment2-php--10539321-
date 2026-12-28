Q1 - ENCAPSULATION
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

Q4 - ABSTRACTION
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
