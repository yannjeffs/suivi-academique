import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { map, Observable } from 'rxjs';
import { Salle } from '../../models/salle';

@Injectable({
  providedIn: 'root'
})
export class SalleService {

  constructor(private http: HttpClient) { }

  getSalle(): Observable<Salle[]> {
    return this.http.get<Salle[]>('http://localhost:8000/salles').pipe();
  }

  saveSalle(salle: Salle): Observable<Salle> {
    return this.http.post<Salle>('http://localhost:8000/salles', salle).pipe(
      map((response: any) => {
        return response;
      })
    );
  }

  updateSalle(salle: Salle): Observable<Salle> {
    return this.http.put<Salle>(`http://localhost:8000/salles/${salle.num_salle}`, salle).pipe(
      map((response: any) => {
        return response;
      })
    );
  }

  deleteSalle(id: string): Observable<any> {
    return this.http.delete<any>(`http://localhost:8000/salles/${id}`).pipe(
      map((response: any) => {
        return response;
      })
    );
  }

  downloadPdf(): Observable<Blob> {
    return this.http.get('http://localhost:8000/salles/pdf/download', {
      responseType: 'blob'  // ✅ Important pour recevoir un fichier
    });
  }
}
