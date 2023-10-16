import { AutocompleteProps } from '@mui/material';

export interface AccessibleUsersProps
  extends Omit<
    AutocompleteProps<App.Data.UserListData, boolean | undefined, boolean | undefined, boolean | undefined>,
    'loading' | 'getOptionLabel' | 'onInputChange' | 'options' | 'filterOptions' | 'renderInput'
  > {}
