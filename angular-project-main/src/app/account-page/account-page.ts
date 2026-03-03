import { Component } from '@angular/core';
import { ActivatedRoute } from '@angular/router';
import { AccountService } from '../services/account-service';
import Swal from 'sweetalert2';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import {forkJoin} from 'rxjs'

@Component({
  selector: 'app-account-page',
  imports:[CommonModule, FormsModule],
  templateUrl: './account-page.html',
  styleUrl: './account-page.css',
})
export class AccountPage {
  
  user_Id: any = '';
  account_Id: any = '';
  displayMessage = ""
  accountInfo:any= []
  transactions :any= []
  amount:any= 0
  accountNumber:any= ''
  receiver_accountNumber: any = ''
  description: any= ""
  loading= true;

  constructor(public actr: ActivatedRoute, private account:AccountService) {}

ngOnInit() {
  this.user_Id = this.actr.snapshot.params['user_Id'];
  this.account_Id = this.actr.snapshot.params['id'];

  

  forkJoin({
    account: this.account.getAccountById(this.account_Id),
    transactions: this.account.getTransactions(this.account_Id)
  }).subscribe(({ account, transactions }: any) => {
    console.log(transactions)
    if (account.status) {
      this.accountInfo = account.account;
      this.accountNumber = account.account.accountNumber;
    }

    if (transactions.status) {
      this.transactions = transactions.transactions;
    }
  });

  this.account.getTransactions(this.account_Id).subscribe((response:any) => {
    console.log(response);
    
  })
}

  transferAmount(myForm:any)
  {
    const transferObj = {
      senderId: this.account_Id,
      fromAccountId: this.account_Id,
      receiverAccountNumber: this.receiver_accountNumber,
      amount: this.amount,
      description: this.description
    }
    console.log(transferObj)
    this.account.transfer(transferObj).subscribe((result:any)=>{
      if(result.status === true)
      {
        Swal.fire('Success', result.message, 'success');
      }
      else{
        Swal.fire('Error', result.message, 'error');
      }
    })
  }
  depositAmount(myForm:any)
  {
    const depositObj = {
      id: this.account_Id,
      amount: this.amount
    }
    // console.log('amount',depositObj.amount)
    this.account.deposit(depositObj).subscribe((result:any)=>{
      if(result.status === true)
      {
        Swal.fire('Success', result.message, 'success');
        // console.log('Deposit successful:', result.newBalance);
      }
      else{
        Swal.fire('Error', result.message, 'error');
      }
    })
  }
  withdrawAmount(myForm:any)
  {
    const withdrawObj = {
      id: this.account_Id,
      amount: myForm.value.amount
    }
    
    this.account.withdraw(withdrawObj).subscribe((result:any)=>{
      if(result.status === true)
        {
          Swal.fire('Success', result.message, 'success');
          console.log(result)
      }
      else{
        Swal.fire('Error', result.message, 'error');
      }
    }
    )
  }
}
