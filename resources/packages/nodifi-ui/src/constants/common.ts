import { NodifiEnumValuesState } from '@nodifi/types';
import { PasswordRequiremetTypes } from '../types';

export const LayoutContext = {
  inline: 'inline',
  drawer: 'drawer',
  modal: 'modal',
} as const;
export type KeyOfLayoutContext = keyof typeof LayoutContext;
export type TypeOfLayoutContext = (typeof LayoutContext)[KeyOfLayoutContext];

export const LoadingStatus = {
  Idle: 'idle',
  Loading: 'loading',
  Pending: 'pending',
  Success: 'success',
  Error: 'error',
} as const;

export const MuiColours = {
  Inherit: 'inherit',
  Action: 'action',
  Disabled: 'disabled',
  Primary: 'primary',
  Secondary: 'secondary',
  Error: 'error',
  Info: 'info',
  Success: 'success',
  Warning: 'warning',
} as const;
export type KeyOfMuiColours = keyof typeof MuiColours;
export type TypeOfMuiColours = (typeof MuiColours)[KeyOfMuiColours];

export const DEFAULT_INDEX = 0;

export const MAX_CURRENCY_VALUE = 9_999_999_999;
export const MIN_CURRENCY_VALUE = -9_999_999_999;
export const MAX_QUOTABLE_VALUE = 10_000_000;

export const DateFormat = {
  DAY_MONTH_YEAR: 'dd/MM/yyyy',
  DAY_MONTH_YEAR_TIME: "dd/MM/yyyy 'at' hh:mm aaa",
  MONTH_YEAR: 'MM/yyyy',
  YEAR_MONTH_DAY: 'yyyy-MM-dd',
  MONTH_YEAR_FOR_CARD: 'MM/yy',
  YEAR_MONTH_DAY_SECOND: 'yyyyMMddss',
  HR_DAY_MONTH_YEAR: 'do MMMM yyyy',
};

export const SortOrder = {
  asc: 'asc',
  desc: 'desc',
} as const;
export type KeyOfSortOrder = keyof typeof SortOrder;
export type TypeOfSortOrder = (typeof SortOrder)[KeyOfSortOrder];

export const stateOptions = [
  {
    value: NodifiEnumValuesState.AustralianCapitalTerritory,
    label: NodifiEnumValuesState.AustralianCapitalTerritory,
  },
  {
    value: NodifiEnumValuesState.NewSouthWales,
    label: NodifiEnumValuesState.NewSouthWales,
  },
  {
    value: NodifiEnumValuesState.NorthernTerritory,
    label: NodifiEnumValuesState.NorthernTerritory,
  },
  {
    value: NodifiEnumValuesState.Queensland,
    label: NodifiEnumValuesState.Queensland,
  },
  {
    value: NodifiEnumValuesState.SouthAustralia,
    label: NodifiEnumValuesState.SouthAustralia,
  },
  {
    value: NodifiEnumValuesState.Tasmania,
    label: NodifiEnumValuesState.Tasmania,
  },
  {
    value: NodifiEnumValuesState.Victoria,
    label: NodifiEnumValuesState.Victoria,
  },
  {
    value: NodifiEnumValuesState.WesternAustralia,
    label: NodifiEnumValuesState.WesternAustralia,
  },
];

export const NodifiIntegrations = {
  salesforce: 'salesforce',
  mycrm: 'mycrm',
  nodifi: 'nodifi',
} as const;

export const PasswordRequiremetsText = {
  minimumCharacters: 'Minimum 12 characters',
  uppercaseCharacters: 'Contains 1 or more uppercase characters',
  specialCharacters: 'Contains 1 or more special characters',
  numbers: 'Contains 1 or more numbers',
  matchPassword: 'Both password match',
} as const;

export const PasswordRequiremets = <PasswordRequiremetTypes[]>[
  {
    text: PasswordRequiremetsText.minimumCharacters,
    valid: (inputPassword?: string) => inputPassword && inputPassword?.length >= 12,
  },
  {
    text: PasswordRequiremetsText.uppercaseCharacters,
    valid: (inputPassword?: string) => inputPassword && /[A-Z]/.test(inputPassword),
  },
  {
    text: PasswordRequiremetsText.specialCharacters,
    valid: (inputPassword?: string) => inputPassword && /[^A-Za-z0-9]/.test(inputPassword),
  },
  {
    text: PasswordRequiremetsText.numbers,
    valid: (inputPassword?: string) => inputPassword && /\d/.test(inputPassword),
  },
  {
    text: PasswordRequiremetsText.matchPassword,
    valid: (inputPassword?: string, confirmPassword?: string) => {
      if (!inputPassword || !confirmPassword) return false;
      return inputPassword === confirmPassword;
    },
  },
];

export const ColorInputFallbackColor = '#000000';

export const HTTP_STATUS = {
  OK: 200,
  CREATED: 201,
  ACCEPTED: 202,
  NO_CONTENT: 204,
  BAD_REQUEST: 400,
  UNAUTHORIZED: 401,
  FORBIDDEN: 403,
  NOT_FOUND: 404,
  METHOD_NOT_ALLOWED: 405,
  CONFLICT: 409,
  UNPROCESSABLE_ENTITY: 422,
  INTERNAL_SERVER_ERROR: 500,
  NOT_IMPLEMENTED: 501,
  BAD_GATEWAY: 502,
  SERVICE_UNAVAILABLE: 503,
  GATEWAY_TIMEOUT: 504,
} as const;

export const UnsavedChangesDialogContent = {
  title: 'Unsaved Changes',
  subTitle: 'There are validation errors.',
  description: 'If you leave this page your changes will not be saved.',
};

export const PageOptionsDefault = [25, 50, 75, 100, 125, 150, 175, 200];
export const PageRowDefault = 100;

export const YesNoOptions = [
  { label: 'Yes', value: true },
  { label: 'No', value: false },
] as const;

/**
 * Re-enables 1Password extension on specific TextFields.
 * The global MuiInputBase theme sets `data-1p-ignore: true` via `slotProps.input` to prevent browser crashes in nested iframes (e.g. Salesforce Canvas Stack).
 * This targets InputBase's `slotProps.input` so the deep merge in `resolveProps` lets the component override win.
 *
 * @example
 * slotProps={{ input: ENABLE_1PASSWORD_AUTOCOMPLETE }}
 */
export const ENABLE_1PASSWORD_AUTOCOMPLETE = { slotProps: { input: { 'data-1p-ignore': false } } } as const;
