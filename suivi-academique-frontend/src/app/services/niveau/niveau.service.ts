import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { map, Observable } from 'rxjs';
import { Niveau } from '../../models/niveau';

@Injectable({
  providedIn: 'root'
})
export class NiveauService {

  constructor(private http: HttpClient) { }

  getNiveaux(): Observable<Niveau[]> {
    return this.http.get<Niveau[]>('http://localhost:8000/niveaux').pipe();
  }

  saveNiveau(niveau: Niveau): Observable<Niveau> {
    return this.http.post<Niveau>('http://localhost:8000/niveaux', niveau).pipe(
      map((response: any) => {
        return response;
      })
    );
  }

  updateNiveau(niveau: Niveau): Observable<Niveau> {
    return this.http.put<Niveau>(`http://localhost:8000/niveaux/${niveau.code_niveau}`, niveau).pipe(
      map((response: any) => {
        return response;
      })
    );
  }

  deleteNiveau(id: number): Observable<any> {
    return this.http.delete<any>(`http://localhost:8000/niveaux/${id}`).pipe(
      map((response: any) => {
        return response;
      })
    )
  }
}
