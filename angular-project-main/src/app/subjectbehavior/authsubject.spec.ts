import { TestBed } from '@angular/core/testing';

import { Authsubject } from './authsubject';

describe('Authsubject', () => {
  let service: Authsubject;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(Authsubject);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
