/**
 * Filter field configuration types for FilterSidebar
 */

export type FilterFieldType = 'autocomplete' | 'dateRange' | 'checkbox';

export interface BaseFilterFieldConfig<TName extends string = string> {
  id: TName;
  label: string;
  type: FilterFieldType;
}

export interface AutocompleteFilterFieldConfig<TName extends string = string> extends BaseFilterFieldConfig<TName> {
  type: 'autocomplete';
  multiple?: boolean;
  options: Array<{ id: string; label: string }>;
  limitTags?: number;
}

export interface DateRangeFilterFieldConfig<TName extends string = string> extends BaseFilterFieldConfig<TName> {
  type: 'dateRange';
  fromId: TName;
  toId: TName;
  maxDate?: Date;
}

export interface CheckboxFilterFieldConfig<TName extends string = string> extends BaseFilterFieldConfig<TName> {
  type: 'checkbox';
}

export type FilterFieldConfig<TName extends string = string> =
  | AutocompleteFilterFieldConfig<TName>
  | CheckboxFilterFieldConfig<TName>
  | DateRangeFilterFieldConfig<TName>;

export interface FilterSidebarConfig<TName extends string = string> {
  title: string;
  fields: FilterFieldConfig<TName>[];
}

/**
 * Filter state structure for URL parameters
 */
export interface FilterState {
  [key: string]: string | string[] | null;
}

/**
 * Dynamic options for filter fields that need to be loaded at runtime
 */
export interface FilterDynamicOptions {
  [fieldId: string]: Array<{ id: string; label: string }>;
}

/**
 * Loading states for individual filter fields
 */
export interface FilterLoadingStates {
  [fieldId: string]: boolean;
}
