var selectedColorOption = "";

$(document).ready(function() {

      // Color Selection 
      const colorButtons = document.querySelectorAll(".option-group .option.list-group-item");
      console.log(colorButtons);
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
      const sizeButtons = document.querySelectorAll(".option-group .option.list-group-item-size");
      
      const savedSizeSelections = JSON.parse(localStorage.getItem("selectedSizes")) || [];
      savedSizeSelections.forEach(id => {
        const button = document.getElementById(id);
        if(button){button.classList.add("selected");}
      });
  
      sizeButtons.forEach(button => {
        button.addEventListener("click", function () {
          this.classList.toggle("selected");
  
          // Get current selected buttons
          const selectedIds = Array.from(sizeButtons)
            .filter(btn => btn.classList.contains("selected"))
            .map(btn => btn.id); 
          // Save to localStorage
          localStorage.setItem("selectedSizes", JSON.stringify(selectedIds));
        });
      }); 

      // Size Selection

      // Package Selection
      const packageButtons = document.querySelectorAll(".option-group .package.list-group-item-package");
      
      const savedPackageSelections = JSON.parse(localStorage.getItem("selectedPackages")) || [];
      savedPackageSelections.forEach(id => {
        const button = document.getElementById(id);
        if(button){button.classList.add("selected");}
      });
  
      packageButtons.forEach(button => {
        button.addEventListener("click", function () {
          this.classList.toggle("selected");
  
          // Get current selected buttons
          const selectedIds = Array.from(packageButtons)
            .filter(btn => btn.classList.contains("selected"))
            .map(btn => btn.id); 
          // Save to localStorage
          localStorage.setItem("selectedPackages", JSON.stringify(selectedIds));
        });
      }); 
      // Package Selection

    });
