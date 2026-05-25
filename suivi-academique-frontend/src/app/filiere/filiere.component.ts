import { FiliereService } from './../services/filiere/filiere.service';
import { CommonModule } from '@angular/common';
import { Component } from '@angular/core';
import { FormsModule, NgForm } from '@angular/forms';
import { Filiere } from '../models/filiere';

@Component({
  selector: 'app-filiere',
  imports: [CommonModule, FormsModule],
  templateUrl: './filiere.component.html',
  styleUrl: './filiere.component.css'
})
export class FiliereComponent {
  filieres: Filiere[] = [];

  constructor(private filiereService: FiliereService) {}

  ngOnInit(): void {
    this.filiereService.getFilieres().subscribe((data => {
      this.filieres = data;
    }))
  }

  onSubmit(form: NgForm) {
    const newFiliere: Filiere = {
      code_filiere: form.value.code_filiere,
      label_filiere: form.value.label_filiere,
      desc_filiere: form.value.desc_filiere
    };

    this.filiereService.saveFilieres(newFiliere).subscribe((filiere: Filiere) => {
      this.filiereService.getFilieres().subscribe((data => {
        this.filieres = data;
      }));
      form.resetForm();
    })
  }
}
