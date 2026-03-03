import { Injectable } from '@angular/core';
import { BehaviorSubject } from 'rxjs';

@Injectable({
  providedIn: 'root'
})
export class Authsubject {
  constructor() { }
  public loginName= new BehaviorSubject<any>(
    {id:'',fullName: ''}
  );
}
