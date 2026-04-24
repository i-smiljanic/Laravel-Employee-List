<form action="" method="">
  <h2>Create a New Employee</h2>

  <!-- Employee Name -->
  <label for="name">Employee Name:</label>
  <input 
    type="text" 
    id="name" 
    name="name" 
    value="{{ old('name') }}" 
    required
  >

  <!-- Employee Strength -->
  <label for="skill">Employee Skill (0-100):</label>
  <input 
    type="number" 
    id="skill" 
    name="skill" 
    required
  >

  <!-- Employee Bio -->
  <label for="bio">Biography:</label>
  <textarea
    rows="5"
    id="bio" 
    name="bio" 
    required
  ></textarea>

  <!-- Employee Education -->
  <label for="education_id">Education:</label>
  <select id="education_id" name="education_id" required>
    <option value="" disabled selected>Select education</option>
    
  </select>

  <button type="submit" class="btn mt-4">Create Employee</button>

  <!-- validation errors -->
  
</form>