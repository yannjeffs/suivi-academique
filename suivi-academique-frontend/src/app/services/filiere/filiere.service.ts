import { Filiere } from './../../models/filiere';
import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { map, Observable } from 'rxjs';
import { NgForm } from '@angular/forms';

@Injectable({
  providedIn: 'root',
})
export class FiliereService {
  constructor(private http: HttpClient) {}

  getFilieres(): Observable<Filiere[]> {
    return this.http.get<Filiere[]>('http://localhost:8000/filieres');
  }

  saveFilieres(filiere: Filiere): Observable<Filiere> {
    return this.http
      .post<Filiere>('http://localhost:8000/filieres', filiere)
      .pipe(
        map((response: any) => {
          return response;
        })
      );
  }

  updateFilieres(filiere: Filiere): Observable<Filiere> {
    return this.http
      .put<Filiere>(
        `http://localhost:8000/filieres/${filiere.code_filiere}`,
        filiere
      )
      .pipe(
        map((response: any) => {
          return response;
        })
      );
  }

  deleteFilieres(id: string): Observable<any> {
    return this.http.delete<any>(`http://localhost:8000/filieres/${id}`).pipe(
      map((response: any) => {
        return response;
      })
    );
  }
}
