export class Salle {
  public num_salle?: string;
  public contenance?: number;
  public statut?: 'DISPONIBLE' | 'NON DISPONIBLE';
  public created_at?: Date;
  public updated_at?: Date;
}

export interface ApiResponse<T> {
  success: boolean;
  data: T;
  message?: string;
  pagination?: {
    total: number;
    per_page: number;
    current_page: number;
    last_page: number;
  };
}
