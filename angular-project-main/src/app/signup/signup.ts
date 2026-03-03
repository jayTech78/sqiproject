import { CommonModule } from '@angular/common';
import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { Router } from '@angular/router';
import { CustomerService } from '../services/customer-service';

@Component({
  selector: 'app-signup',
  imports: [FormsModule, CommonModule],
  templateUrl: './signup.html',
  styleUrl: './signup.css',
})
export class Signup {
  constructor(public router: Router, private cust: CustomerService) {}

  public fullName: string = '';
  public passWord: string = '';
  public email: string = '';
  public phoneNumber: string = '';
  private selectedFile: File | null = null;

  // ✅ File input handler
  onFileSelected(event: any) {
    this.selectedFile = event.target.files[0];
  }

  // ✅ Submit form with FormData
  onSubmit(myForm: any) {
    const formData = new FormData();
    formData.append('fullName', this.fullName);
    formData.append('email', this.email);
    formData.append('phoneNumber', this.phoneNumber);
    formData.append('password', this.passWord);

    if (this.selectedFile) {
      formData.append('profilePicture', this.selectedFile);
    }
    console.log(formData.get('password'))
    this.cust.signUp(formData).subscribe({
      next: (res) => {
        if(res.status == true)
          {
            this.router.navigate(['/signin'])
          }
          console.log('Result:', res);

      },
      error: (err) => {
        console.error('Error:', err);
      },
    });
  }
}
