import { Theme } from '@mui/material/styles';
import {
  Alert,
  AppBar,
  Autocomplete,
  Button,
  Chip,
  CssBaseline,
  FormHelperText,
  FormLabel,
  IconButton,
  InputBase,
  OutlinedInput,
  Select,
  Stack,
  Tab,
  TableCell,
  TableRow,
  Tabs,
  TextField,
  ToggleButton,
  Typography,
} from './overrides';

export const componentsOverride = (theme: Theme) => {
  return Object.assign(
    Alert(theme),
    ToggleButton(theme),
    Typography(),
    Button(theme),
    Select(theme),
    FormLabel(theme),
    FormHelperText(theme),
    CssBaseline(theme),
    Autocomplete(theme),
    Tab(),
    Tabs(),
    TableCell(theme),
    TableRow(theme),
    IconButton(theme),
    Chip(theme),
    InputBase(),
    Stack(),
    TextField(theme),
    AppBar(),
    OutlinedInput(theme)
  );
};
