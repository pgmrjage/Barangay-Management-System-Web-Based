<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Barangay Household Profiling</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#f1f5f9;
    padding:30px;
}

.form-container{
    max-width:900px;
    margin:auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);

    height:90vh;
    overflow-y:auto;
}

h2{
    text-align:center;
    color:#0f172a;
    margin-bottom:20px;
}

.section{
    margin-bottom:25px;
}

.section h3{
    color:#2563eb;
    border-left:4px solid #2563eb;
    padding-left:10px;
    margin-bottom:15px;
}

label{
    display:block;
    margin-top:10px;
    margin-bottom:5px;
    font-size:13px;
    color:#334155;
}

input,
select,
textarea{
    width:100%;
    padding:10px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    outline:none;
}

input:focus,
select:focus,
textarea:focus{
    border-color:#2563eb;
}

button{
    border:none;
    padding:12px;
    border-radius:8px;
    cursor:pointer;
    font-size:14px;
}

.submit-btn{
    width:100%;
    background:#2563eb;
    color:white;
    margin-top:20px;
}

.submit-btn:hover{
    background:#1d4ed8;
}

.add-btn{
    background:#16a34a;
    color:white;
    margin-top:15px;
}

.add-btn:hover{
    background:#15803d;
}

.member-card{
    margin-top:20px;
    border:1px solid #dbeafe;
    background:#f8fafc;
    padding:15px;
    border-radius:10px;
}

.member-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

.member-title{
    font-weight:bold;
    color:#2563eb;
}

.remove-btn{
    background:#dc2626;
    color:white;
    padding:8px 15px;
}

.remove-btn:hover{
    background:#b91c1c;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.summary-box{
    background:#eff6ff;
    border:1px solid #bfdbfe;
    padding:12px;
    border-radius:8px;
    margin-top:10px;
}

.note{
    margin-top:15px;
    color:#64748b;
    font-size:12px;
    text-align:center;
}

</style>
</head>
<body>

<div class="form-container">

<h2>Barangay Household Profiling Form</h2>

<form action="save_household.php" method="POST">

<!-- HOUSEHOLD INFO -->
<div class="section">
    <h3>Basic Information</h3>

    <div class="grid">

        <div>
            <label>Surname</label>
            <input type="text" name="surname" placeholder="Surname">
        </div>
        <div>
            <label>First Name</label>
            <input type="text" name="first_name" placeholder="First Name">
        </div>
        <div>
            <label>Middle Initial</label>
            <input type="text" name="middle_initial" placeholder="Middle Initial">
        </div>
        <div>
            <label for="qualifier">Qualifier</label>
            <select name="qualifier" id=>
                <option value="">Please Choose</option>
                <option value="Sr">Sr.</option>
                <option value="Jr">Jr.</option>
                <option value="III">III.</option>
                <option value="III">II</option>
            </select>
        </div>
        <div>
            <label for="sex">Sex</label>
            <select name="sex" id=>
                <option value="">Please Choose</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>                
            </select>
        </div>
        <div>
            <label for="">Birthdate</label>
            <input type="date" name="" id="">
        </div>
        <div>
            <label for="">Place of Birth</label>
            <input type="text" name="" id="">
        </div>
        <div>
            <label for="civil_status">Civil Status</label>
            <select name="civil_status" id=>
                <option value="">Please Choose</option>
                <option value="single">Single</option>
                <option value="married">Married</option>
                <option value="divorced">Divorced / Separated</option>                
                <option value="commonlaw">Common Law / Live-in</option>                
            </select>
        </div>
        
    </div>
</div>



<!-- LOCATION -->
<div class="section">
    <h3>Location Information</h3>

    <label>Purok / Zone</label>
    <input type="text" name="purok" required>

    <label>Complete Address</label>
    <input type="text" name="address" required>

    <label>Landmark</label>
    <input type="text" name="landmark">

</div>

<!-- HOUSEHOLD HEAD -->
<div class="section">
    <h3>Household Head</h3>

    <div class="grid">

        <div>
            <label>Full Name</label>
            <input type="text" name="head_name" required>
        </div>

        <div>
            <label>Contact Number</label>
            <input type="text" name="contact_number">
        </div>

        <div>
            <label>Gender</label>
            <select name="gender">
                <option value="">Select</option>
                <option>Male</option>
                <option>Female</option>
            </select>
        </div>

        <div>
            <label>Civil Status</label>
            <select name="civil_status">
                <option>Single</option>
                <option>Married</option>
                <option>Widowed</option>
                <option>Separated</option>
            </select>
        </div>

    </div>
</div>

<!-- HOUSING DETAILS -->
<div class="section">
    <h3>Housing Details</h3>

    <div class="grid">

        <div>
            <label>House Type</label>
            <select name="house_type">
                <option>Concrete</option>
                <option>Semi-Concrete</option>
                <option>Light Materials</option>
            </select>
        </div>

        <div>
            <label>Ownership</label>
            <select name="ownership">
                <option>Owned</option>
                <option>Rented</option>
                <option>Shared</option>
            </select>
        </div>

        <div>
            <label>Electricity</label>
            <select name="electricity">
                <option>Yes</option>
                <option>No</option>
            </select>
        </div>

        <div>
            <label>Water Source</label>
            <select name="water_source">
                <option>NAWASA</option>
                <option>Deep Well</option>
                <option>Shared</option>
                <option>Others</option>
            </select>
        </div>

    </div>
</div>

<!-- FAMILY MEMBERS -->
<div class="section">

    <h3>Family Members</h3>

    <div class="summary-box">
        Total Family Members:
        <strong id="memberCount">0</strong>
    </div>

    <div id="familyMembers"></div>

    <button
        type="button"
        class="add-btn"
        onclick="addMember()">
        + Add Family Member
    </button>

</div>

<button type="submit" class="submit-btn">
    Save Household Profile
</button>

<div class="note">
    Ensure all information is complete and accurate.
</div>

</form>

</div>

<script>

let memberIndex = 0;

function updateMemberCount(){

    const count =
    document.querySelectorAll('.member-card').length;

    document.getElementById('memberCount').innerText = count;
}

function calculateAge(birthInput, ageInput){

    const birthDate = new Date(birthInput.value);

    const today = new Date();

    let age =
    today.getFullYear() -
    birthDate.getFullYear();

    const month =
    today.getMonth() -
    birthDate.getMonth();

    if(
        month < 0 ||
        (month === 0 &&
        today.getDate() < birthDate.getDate())
    ){
        age--;
    }

    ageInput.value = age;
}

function addMember(){

    memberIndex++;

    const container =
    document.getElementById('familyMembers');

    const card =
    document.createElement('div');

    card.className = 'member-card';

    card.id = 'member-'+memberIndex;

    card.innerHTML = `
    
    <div class="member-header">
        <span class="member-title">
            Family Member #${memberIndex}
        </span>

        <button
            type="button"
            class="remove-btn"
            onclick="removeMember(${memberIndex})">
            Remove
        </button>
    </div>

    <div class="grid">

        <div>
            <label>Full Name</label>
            <input type="text" name="member_name[]">
        </div>

        <div>
            <label>Relationship</label>
            <select name="relationship[]">
                <option>Spouse</option>
                <option>Son</option>
                <option>Daughter</option>
                <option>Father</option>
                <option>Mother</option>
                <option>Brother</option>
                <option>Sister</option>
                <option>Relative</option>
                <option>Others</option>
            </select>
        </div>

        <div>
            <label>Gender</label>
            <select name="member_gender[]">
                <option>Male</option>
                <option>Female</option>
            </select>
        </div>

        <div>
            <label>Birthdate</label>
            <input
                type="date"
                name="birthdate[]"
                onchange="
                calculateAge(
                    this,
                    this.parentElement.nextElementSibling.querySelector('input')
                )">
        </div>

        <div>
            <label>Age</label>
            <input
                type="number"
                name="age[]"
                readonly>
        </div>

        <div>
            <label>Civil Status</label>
            <select name="member_civil_status[]">
                <option>Single</option>
                <option>Married</option>
                <option>Widowed</option>
                <option>Separated</option>
            </select>
        </div>

        <div>
            <label>Occupation</label>
            <input type="text" name="occupation[]">
        </div>

        <div>
            <label>Educational Attainment</label>
            <input type="text" name="education[]">
        </div>

        <div>
            <label>PWD</label>
            <select name="pwd[]">
                <option>No</option>
                <option>Yes</option>
            </select>
        </div>

        <div>
            <label>Senior Citizen</label>
            <select name="senior[]">
                <option>No</option>
                <option>Yes</option>
            </select>
        </div>

        <div>
            <label>Registered Voter</label>
            <select name="voter[]">
                <option>No</option>
                <option>Yes</option>
            </select>
        </div>

        <div>
            <label>PhilHealth Number</label>
            <input type="text" name="philhealth[]">
        </div>

    </div>
    `;

    container.appendChild(card);

    updateMemberCount();
}

function removeMember(id){

    const card =
    document.getElementById('member-'+id);

    if(card){
        card.remove();
    }

    updateMemberCount();
}

</script>

</body>
</html>