import { SalleService } from './salle.service';
import { TestBed } from '@angular/core/testing';

describe('SalleService', () => {
  let service: SalleService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(SalleService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
