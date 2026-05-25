import { Injectable } from '@angular/core';
import { BehaviorSubject, Observable, tap } from 'rxjs';
import { AuthResponse, RegisterRequest } from '../models/personnel';
import { HttpClient } from '@angular/common/http';

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private userSubject: BehaviorSubject<string | null>;
  public user: Observable<string | null>;

  constructor(private http: HttpClient) {
    const savedUser = localStorage.getItem('user');
    this.userSubject = new BehaviorSubject<string | null>(savedUser);
    this.user = this.userSubject.asObservable();
  }

  public get userValue(): string | null {
    return this.userSubject.value;
  }

  public isLoggedIn(): boolean {
    return this.userSubject.value !== null;
  }

  register(data: RegisterRequest): Observable<AuthResponse> {
    return this.http.post<AuthResponse>('http://localhost:8000/api/register', data).pipe(
      tap(response => {
        if (response.success) {
          this.setSession(response.data.user, response.data.token);
        }
      })
    );
  }

  login(username: string, password: string): boolean {
    if (username && password.length >= 4) {
      localStorage.setItem('user', username);
      this.userSubject.next(username);
      return true;
    }
    return false;
  }

  logout(): void {
    localStorage.removeItem('user');
    this.userSubject.next(null);
  }

  isAuthenticated(): boolean {
    // Vérifier si l'utilisateur a un token valide
    const token = localStorage.getItem('token');
    return !!token;
  }
}
