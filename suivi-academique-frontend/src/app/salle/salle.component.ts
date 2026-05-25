import { Component } from '@angular/core';
import { Salle } from '../models/salle';
import { SalleService } from '../services/salle/salle.service';
import { CommonModule } from '@angular/common';

@Component({
  selector: 'app-salle',
  imports: [CommonModule],
  templateUrl: './salle.component.html',
  styleUrl: './salle.component.css'
})
export class SalleComponent {
  salles: Salle[] = [];
  loading: boolean = false;
  error: string = '';
  downloadingPdf: boolean = false;

  constructor(private salleService: SalleService) { }

  ngOnInit(): void {
    this.loadSalles();
  }

  loadSalles(): void {
    this.loading = true;
    this.error = '';

    this.salleService.getSalle().subscribe({
      next: (data: any) => {
        this.salles = data;
        this.loading = false;
      },
      error: (error: any) => {
        this.error = error.message;
        this.loading = false;
        console.error('Erreur lors du chargement des salles:', error);
      }
    });
  }

  deleteSalle(id: string): void {
    if (confirm('Êtes-vous sûr de vouloir supprimer cette salle ?')) {
      this.salleService.deleteSalle(id).subscribe({
        next: () => {
          this.salles = this.salles.filter(s => s.num_salle !== id);
          alert('Salle supprimée avec succès');
        },
        error: (error: any) => {
          alert('Erreur lors de la suppression: ' + error.message);
        }
      });
    }
  }

  downloadPdf(): void {
    this.downloadingPdf = true;

    this.salleService.downloadPdf().subscribe({
      next: (blob) => {
        // Créer un lien de téléchargement
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `salles_${new Date().getTime()}.pdf`;
        link.click();

        // Libérer la mémoire
        window.URL.revokeObjectURL(url);

        this.downloadingPdf = false;
      },
      error: (error) => {
        console.error('Erreur lors du téléchargement du PDF:', error);
        alert('Erreur lors du téléchargement du PDF');
        this.downloadingPdf = false;
      }
    });
  }
}
