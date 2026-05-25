import { Component } from '@angular/core';
import { Router, RouterLink } from '@angular/router';
import { LoginModalComponent } from '../login-modal/login-modal.component';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-header',
  imports: [RouterLink, LoginModalComponent, CommonModule],
  templateUrl: './header.component.html',
  styleUrl: './header.component.css'
})
export class HeaderComponent {

  constructor(private router: Router) {

  }

  username = "bryan"
  isConnected: boolean = false

  recuperer(data: string) {
    console.log('Données reçues du composant enfant header : '+ data);
    this.isConnected = true;
  }

  deconnexion() {
    localStorage.removeItem('username');
    this.isConnected = false;
    this.router.navigate(['/'])
  }
}


