import {
  Autocomplete,
  Button,
  CssBaseline,
  FormHelperText,
  FormLabel,
  Select,
  TableCell,
  TableRow,
  ToggleButton,
  Typography,
} from '@/themes/overrides';
import { Theme } from '@mui/material/styles';

export const componentsOverride = (theme: Theme) => {
  return Object.assign(
    ToggleButton(theme),
    Typography(theme),
    Button(theme),
    Select(theme),
    FormLabel(theme),
    FormHelperText(theme),
    CssBaseline(theme),
    Autocomplete(theme),
    TableCell(theme),
    TableRow(theme)
  );
};
