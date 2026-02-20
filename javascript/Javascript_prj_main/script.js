var selectedColorOption = "";

$(document).ready(function() {

      // Color Selection
      alert("Welcome to the Color Selection Page!");   
      const colorButtons = document.querySelectorAll(".option-group .option .list-group-item");
  
      // Color Selection
      const savedSelections = JSON.parse(localStorage.getItem("selectedColors")) || [];
      savedSelections.forEach(id => {
        const button = document.getElementById(id);
        if(button){button.classList.add("selected");}
      });
  
      colorButtons.forEach(button => {
        button.addEventListener("click", function () {
          this.classList.toggle("selected");
  
          // Get current selected buttons
          const selectedIds = Array.from(colorButtons)
            .filter(btn => btn.classList.contains("selected"))
            .map(btn => btn.id); 
          // Save to localStorage
          localStorage.setItem("selectedColors", JSON.stringify(selectedIds));
        });
      }); 

      // Color Selection

      // Size Selection     
      const SizeButtons = document.querySelectorAll(".option-group .option .list-group-item");
  
      // Restore selections from localStorage on page load
      const savedSizeSelections = JSON.parse(localStorage.getItem("selectedColors")) || [];
      savedSizeSelections.forEach(id => {
        const button = document.getElementById(id);
        if(button){button.classList.add("selected");}
      });
  
      SizeButtons.forEach(button => {
        button.addEventListener("click", function () {
          this.classList.toggle("selected");
  
          // Get current selected buttons
          const selectedIds = Array.from(SizeButtons)
            .filter(btn => btn.classList.contains("selected"))
            .map(btn => btn.id); 
          // Save to localStorage
          localStorage.setItem("selectedSizes", JSON.stringify(selectedIds));
        });
      }); 

      // Size Selection 
      
      // Package Selection

      const PackageButtons = document.querySelectorAll(".option-group .option .list-group-item");
  
      // Restore selections from localStorage on page load
      const savedPackageSelections = JSON.parse(localStorage.getItem("selectedColors")) || [];
      savedPackageSelections.forEach(id => {
        const button = document.getElementById(id);
        if(button){button.classList.add("selected");}
      });
  
      SizeButtons.forEach(button => {
        button.addEventListener("click", function () {
          this.classList.toggle("selected");
  
          // Get current selected buttons
          const selectedIds = Array.from(SizeButtons)
            .filter(btn => btn.classList.contains("selected"))
            .map(btn => btn.id); 
          // Save to localStorage
          localStorage.setItem("selectedSizes", JSON.stringify(selectedIds));
        });
      }); 

      // Package Selection

});
