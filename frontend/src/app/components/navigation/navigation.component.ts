import { Component } from '@angular/core';
import { RESOURCE_DEFINITIONS } from '../../resource-definitions';

@Component({
  selector: 'app-navigation',
  templateUrl: './navigation.component.html',
  styleUrls: ['./navigation.component.css']
})
export class NavigationComponent {
  resources = RESOURCE_DEFINITIONS;
}
