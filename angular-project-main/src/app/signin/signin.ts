import { CommonModule } from '@angular/common';
import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { CustomerService } from '../services/customer-service';
import { Router } from '@angular/router';
import { Authsubject } from '../subjectbehavior/authsubject';

@Component({
  selector: 'app-signin',
  imports: [CommonModule, FormsModule],
  templateUrl: './signin.html',
  styleUrl: './signin.css',
})
export class Signin {
  constructor(
    public cust: CustomerService,
    private router: Router,
    private subj: Authsubject
  ) {}

  // properties
  email = '';
  password = '';
  newDetails = [{ id: '', fullName: '' }];
  id = '';

  // methods
  signIn() {
    const signInObj = {
      email: this.email,
      password: this.password,
    };
    this.cust.signIn(signInObj).subscribe((result: any) => {
      if (result.status === true) {
        this.id = result.user.id;
        this.newDetails.push({
          id: result.user.id,
          fullName: result.user.fullName,
        });
        localStorage.setItem('name', result.user.fullName);
        this.subj.loginName.next(this.newDetails);
        this.router.navigate(['/dashboard', result.user.id], {
          queryParams: { userId: this.id },
        });
      } else {
        console.log('Error:', result);
      }
    });
  }
}
