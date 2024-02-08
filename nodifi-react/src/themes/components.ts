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
  Tab,
  TableCell,
  TableRow,
  Tabs,
  TextField,
  ToggleButton,
  Typography,
} from '@/themes/overrides';
import { Theme } from '@mui/material/styles';

export const componentsOverride = (theme: Theme) => {
  return Object.assign(
    ToggleButton(theme),
    Typography(),
    Button(theme),
    Select(theme),
    FormLabel(theme),
    FormHelperText(theme),
    CssBaseline(theme),
    Autocomplete(theme),
    Tab(),
    Tabs(theme),
    TableCell(theme),
    TableRow(theme),
    IconButton(),
    Chip(theme),
    Stack(),
    TextField(theme),
    AppBar()
  );
};
