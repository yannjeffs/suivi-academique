import { CommonModule } from '@angular/common';
import { Component, EventEmitter, Input, Output } from '@angular/core';
import { FormsModule, NgForm } from '@angular/forms';
import { Router } from '@angular/router';

declare var window: any

@Component({
  selector: 'app-login-modal',
  imports: [FormsModule, CommonModule],
  templateUrl: './login-modal.component.html',
  styleUrl: './login-modal.component.css'
})
export class LoginModalComponent {
  @Input() login?: string
  @Output() sortie = new EventEmitter<string>();

  constructor(private router: Router) {

  }

  fermer() {
    this.sortie.emit("Données venant du composant enfant login");
  }

  connexion(form: NgForm) {
    console.log(form.value)
    if (form.value.login == "admin" && form.value.password == 'admin') {
      localStorage.setItem('username', form.value.login);
      this.sortie.emit("Connexion réussie");
      this.router.navigate(['/'])
      this.hideModel()
    } else {
      alert('Login ou mot de passe incorrect')
    }
  }

  hideModel() {
    const loginModal = document.getElementById('loginModal');
    if(loginModal) {
      const modal = window.bootstrap.Modal.getInstance(loginModal) 
      modal.hide();
    }
  }

}
