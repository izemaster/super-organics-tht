## Part 1 — Debug & Review 

Below is a simplified controller currently used in production.
class LeadController extends Controller
{
   public function index()
   {
       $leads = DB::table('leads')->get();

       foreach ($leads as $lead) {
           $lead->user = DB::table('users')
               ->where('id', $lead->assigned_user_id)
               ->first();
       }

       return response()->json($leads);
   }
}
**Questions**
Answer the following:
1. What performance problem exists in this code?

    When the leads table grows, too many queries are going to be executed, causing performance issues. 
2. How would you fix it in Laravel?
    Refactoring to make it run a single query, using joins or Eloquent.
    ```
    class LeadController extends Controller
    {
        public function index()
        {
            $leadsWithUsers = DB::table('leads')
                        ->select([
                            'leads.*',
                            'users.id as user_id',
                            'users.name as user_name',
                            'users.email as user_email',
                            'users.created_at as user_created_at',
                            'users.updated_at as user_updated_at'
                        ])
                        ->leftJoin('users','leads.assigned_user_id','=','users.id')
                        ->get();

        return response()->json($leadsWithUsers);
        }
    }
    ```

3. If the table grows to 1M leads, what database changes would you consider?
    Add indexes to foreign keys and common filtering columns, optimize column data types, improve queries to select only required columns.
    On the Laravel side, use raw queries instead of the ORM, add pagination or chunking.

## Part 2 — Data Modeling (15 minutes)
We want to add a feature:
Sales reps should be able to add notes to a lead.
Example:
Lead: Green Earth Market

**Notes:**
    - Called buyer, interested in organic line
    - Wants wholesale pricing sheet
**Task**
Design the database schema for this feature.
Provide:
Table structure, Indexes, Laravel migration


**Example format:**

lead_notes
---------
id
lead_id
user_id
note
created_at

1. Database Schema
```
    leads
    ---------
    id bigint(20) unsigned PK 
    name varchar(255)
    email varchar(255) UNIQUE
    assigned_user_id varchar(255) FK idx
    created_at timestamp idx
    updated_at timestamp

    lead_notes
    ---------
    id  bigint(20) unsigned PK 
    lead_id bigint(20) unsigned FK idx 
    user_id bigint(20) unsigned FK idx
    note text
    created_at timestamp idx
    updated_at timestamp
```
**Laravel migrations included in the repo**

2. How would you query the latest note for each lead efficiently?
    Using a subquery because it is more realiable.
```
    SELECT *
    FROM lead_notes ln
    WHERE created_at = (
        SELECT MAX(created_at)
        FROM lead_notes
        WHERE lead_id = ln.lead_id
    );
```
## Part 3 — Feature Implementation
    Spin up a laravel application for this and include it in your submission.
    Implement an API endpoint:
    POST /api/leads/{lead}/notes

    Example request:
    {
    "note": "Buyer wants to review wholesale pricing."
    }
    Requirements:
    - Save the note
    - Associate with logged-in user
    - Return the created note

    Expected pieces:
    - Model
    - Migration
    - Controller method
    - Validation


    You **do not need** to build authentication.
    Assume Auth::user() exists.

**See the solution on this repo**

## Part 4 — Engineering Thinking
Answer briefly:
1. If this CRM grows to 50 sales reps and 500k leads, what would you improve next?
    I would start adding indexes based on common queries, add pagination instead of full table reads, review existing queries to remove unnecesary queried columns and evaluate archiving past data to a different table if the queries are more focused on recent registries.

2. Where could AI automation help this CRM?
    - AI can generate notes based on mail or call history
    - Sentiment detection from lead interaction
    - Help with lead scoring based on information stored on the application, to focus on the leads with higher conversion probability


**Submission**
Provide:
- GitHub repo or
- ZIP


Include a README with answers.
