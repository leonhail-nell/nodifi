import {
  AppBar,
  Autocomplete,
  Button,
  Chip,
  CssBaseline,
  FormHelperText,
  FormLabel,
  IconButton,
  Select,
  Stack,
  TableCell,
  TableRow,
  TextField,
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
    TableRow(theme),
    IconButton(),
    Chip(theme),
    Stack(),
    TextField(theme),
    AppBar()
  );
};
