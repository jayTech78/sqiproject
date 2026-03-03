import { Routes } from '@angular/router';
import { Signup } from './signup/signup';
import { Signin } from './signin/signin';
import { Dashboard } from './dashboard/dashboard';
import { AccountPage } from './account-page/account-page';

export const routes: Routes = [
  { path: '', component: Signup },
  { path: 'signin', component: Signin },
  { path: 'dashboard/:id', component: Dashboard },
  { path: 'dashboard/:user_Id/account/:id', component: AccountPage },
];