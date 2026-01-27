import { FormControlLabel, Switch, Typography } from '@mui/material';

interface MarketingSwitchProps {
  label: string;
  checked: boolean;
  onChange: () => void;
}

export const MarketingSwitch = ({ label, checked, onChange }: MarketingSwitchProps) => (
  <FormControlLabel
    control={<Switch checked={checked} onChange={onChange} />}
    label={<Typography variant={'body2'}>{label}</Typography>}
    sx={{ ml: 0 }}
  />
);
