import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';
import { environment } from '../../environments/environment';

@Injectable({ providedIn: 'root' })
export class ApiService {
  constructor(private http: HttpClient) {}

  list(endpoint: string): Observable<any[]> {
    return this.http.get<any[]>(`${environment.apiBaseUrl}/${endpoint}`);
  }

  create(endpoint: string, payload: any): Observable<any> {
    return this.http.post<any>(`${environment.apiBaseUrl}/${endpoint}`, payload);
  }

  update(endpoint: string, id: string, payload: any): Observable<any> {
    return this.http.put<any>(`${environment.apiBaseUrl}/${endpoint}/${encodeURIComponent(id)}`, payload);
  }

  delete(endpoint: string, id: string): Observable<void> {
    return this.http.delete<void>(`${environment.apiBaseUrl}/${endpoint}/${encodeURIComponent(id)}`);
  }
}
