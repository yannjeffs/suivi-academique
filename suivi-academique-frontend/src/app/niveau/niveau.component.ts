import { Component } from '@angular/core';
import { Niveau } from '../models/niveau';
import { NiveauService } from '../services/niveau/niveau.service';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-niveau',
  imports: [CommonModule],
  templateUrl: './niveau.component.html',
  styleUrl: './niveau.component.css'
})
export class NiveauComponent {
  niveaux: Niveau[] = [];
  loading: boolean = false;
  error: string = '';

  constructor(private niveauService: NiveauService) { }
  ngOnInit(): void {
    this.loadNiveaux();
  }
  loadNiveaux(): void {
    this.loading = true;
    this.error = '';

    this.niveauService.getNiveaux().subscribe({
      next: (data: any) => {
        this.niveaux = data;
        this.loading = false;
      },
      error: (error: any) => {
        this.error = error.message;
        this.loading = false;
        console.error('Erreur lors du chargement des niveaux: ', error);
      }
    })
  }

  deleteNiveau(id: number): void {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce niveau ?')) {
      this.niveauService.deleteNiveau(id).subscribe({
        next: () => {
          this.niveaux = this.niveaux.filter(n => n.code_niveau !== id);
          alert('Niveau supprimé avec succès');
        }
      })
    }
  }
}
