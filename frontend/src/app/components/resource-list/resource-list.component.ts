import { Component, OnInit } from '@angular/core';
import { ActivatedRoute } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { RESOURCE_DEFINITIONS } from '../../resource-definitions';
import { ResourceDefinition } from '../../models';

@Component({
  templateUrl: './resource-list.component.html',
  styleUrls: ['./resource-list.component.css']
})
export class ResourceListComponent implements OnInit {
  resource: ResourceDefinition | undefined;
  records: any[] = [];
  form: any = {};
  editingId: string | null = null;
  loading = false;
  error = '';

  constructor(private route: ActivatedRoute, private api: ApiService) {}

  ngOnInit(): void {
    this.route.paramMap.subscribe(params => {
      const endpoint = params.get('endpoint');
      this.resource = RESOURCE_DEFINITIONS.find(item => item.endpoint === endpoint);
      this.resetForm();
      this.load();
    });
  }

  resetForm(): void {
    this.form = {};
    this.editingId = null;
    if (this.resource) {
      this.resource.fields.forEach(field => this.form[field] = '');
    }
  }

  load(): void {
    if (!this.resource) { return; }
    this.loading = true;
    this.error = '';
    this.api.list(this.resource.endpoint).subscribe({
      next: records => { this.records = records; this.loading = false; },
      error: () => { this.error = 'Unable to load records.'; this.loading = false; }
    });
  }

  save(): void {
    if (!this.resource) { return; }
    this.loading = true;
    const endpoint = this.resource.endpoint;
    const primaryKey = this.resource.primaryKey;
    const request = this.editingId
      ? this.api.update(endpoint, this.editingId, this.form)
      : this.api.create(endpoint, this.form);

    request.subscribe({
      next: () => { this.resetForm(); this.load(); },
      error: () => { this.error = 'Unable to save record.'; this.loading = false; }
    });
  }

  edit(record: any): void {
    if (!this.resource) { return; }
    this.form = { ...record };
    this.editingId = record[this.resource.primaryKey];
  }

  remove(record: any): void {
    if (!this.resource) { return; }
    const id = record[this.resource.primaryKey];
    if (!confirm(`Delete record ${id}?`)) { return; }
    this.loading = true;
    this.api.delete(this.resource.endpoint, id).subscribe({
      next: () => this.load(),
      error: () => { this.error = 'Unable to delete record.'; this.loading = false; }
    });
  }
}
