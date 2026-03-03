import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
@Injectable({
  providedIn: 'root'
})
export class CustomerService {
  constructor(public http: HttpClient)
  {
     
  }
  public signUp(registerObj: Object)
  {
    return this.http.post<any>("http://localhost/MyProject/routes/userRoute.php?action=register",registerObj)
  }
  public signIn(loginObj :Object)
  {
    return this.http.post<any>("http://localhost/MyProject/routes/userRoute.php?action=login", loginObj);
  }
}
