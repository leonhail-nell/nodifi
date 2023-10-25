import { AutocompleteProps } from '@mui/material';

export interface AccessibleUsersProps
  extends Omit<
    AutocompleteProps<App.Data.UserListData, false, boolean | undefined, false>,
    'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'renderInput'
  > {}
