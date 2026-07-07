import { Component } from '@angular/core';
import { RESOURCE_DEFINITIONS } from '../../resource-definitions';

@Component({
  templateUrl: './dashboard.component.html',
  styleUrls: ['./dashboard.component.css']
})
export class DashboardComponent {
  resources = RESOURCE_DEFINITIONS;
}
