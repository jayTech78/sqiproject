import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';

@Injectable({
  providedIn: 'root'
})
export class Dashboardservice {
  constructor(public http: HttpClient)
  {

  }
  public onload(user_Id: any)
  {
    return this.http.get<any>('http://localhost/MyProject/routes/accountRoute.php?action=getAccountByUser'+'&user_Id='+user_Id)
  }
  public addAccount(accountObj :any)
  {
    return this.http.post<any>('http://localhost/MyProject/routes/accountRoute.php?action=createAccount',accountObj)
  }
}