import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';

@Injectable({
  providedIn: 'root',
})
export class AccountService {
  constructor(public http: HttpClient) {}

  public getTransactions(accountId: any) {
    const id:any= accountId;
    console.log('Account ID in service:', accountId);
    return this.http.post<any>(
      'http://localhost/MyProject/routes/transactionRoute.php?action=getTransactions', {id});
  }
  public transfer(transferObj: object) {
    // transfer logic here
    return this.http.post<any>(
      'http://localhost/MyProject/routes/transactionRoute.php?action=transfer',
      transferObj
    );
  }
  public deposit (depositObj: object) {
    return this.http.post<any>('http://localhost/MyProject/routes/transactionRoute.php?action=deposit', depositObj)
  }
  public withdraw (withdrawObj: object) {
    return this.http.post<any>('http://localhost/MyProject/routes/transactionRoute.php?action=withdraw', withdrawObj);
   }
  public getAccountById(accountId: any) {
    const id:any= accountId
    // console.log(accountId)
    return this.http.get<any>('http://localhost/MyProject/routes/accountRoute.php?action=getAccountDetails&id='
    + id);
  }
}