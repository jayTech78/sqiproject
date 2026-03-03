import { CommonModule } from '@angular/common';
import { Component } from '@angular/core';
import { Authsubject } from '../subjectbehavior/authsubject';
import { RouterLink } from '@angular/router';
import { ActivatedRoute } from '@angular/router';
import { Dashboardservice } from '../services/dashboardservice';
import Swal from 'sweetalert2';
import { FormsModule } from '@angular/forms';

@Component({
  selector: 'app-dashboard',
  imports: [CommonModule, FormsModule, RouterLink],
  templateUrl: './dashboard.html',
  styleUrl: './dashboard.css',
})
export class Dashboard {
  constructor(
    public actr: ActivatedRoute,
    private logInInfo: Authsubject,
    public dash: Dashboardservice
  ) {}

  // properties
  user_Id: any;
  fullName: any;
  accounts: any = [];
  displaymessage = '';

  //Account Properties
  accountType = '';
  // methods
  ngOnInit() {
    this.user_Id = this.actr.snapshot.params['id'];
    this.fullName = localStorage.getItem('name');
    // console.log('UserId in dashboard:', this.user_Id);
    this.dash.onload(this.user_Id).subscribe((result: any) => {
      // console.log('firstresult:',result)
      if (result.status === false) {
        this.displaymessage = 'No Accounts Found';
      } else {
        this.accounts.push(result.accounts);
        // console.log('accounts:',this.accounts)
      }
    });
  }
  addAccount(myForm: any) {
    const accountObj = {
      accountType: this.accountType,
      user_Id: this.user_Id,
    };
    // console.log(accountObj)
    this.dash.addAccount(accountObj).subscribe((result: any) => {
      // console.log(result);
      if (result.status === true) {
        this.displaymessage = result.message
        Swal.fire('Success', result.message, 'success');
        this.ngOnInit()
      } else {
        this.displaymessage = result.message;
        Swal.fire('Error', this.displaymessage, 'error');
      }
    });
  }
}
