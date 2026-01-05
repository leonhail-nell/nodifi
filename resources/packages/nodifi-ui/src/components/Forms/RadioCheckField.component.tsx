import { ButtonBase, FormControlLabel, FormControlLabelProps, Radio, styled } from '@mui/material';
import { forwardRef } from 'react';

const StyledFormControlLabel = styled(FormControlLabel)(({ theme, checked }) => ({
  paddingTop: 5,
  margin: 0,
  paddingBottom: 5,
  paddingLeft: 8,
  paddingRight: 8,
  border: `1px solid ${checked ? theme.palette.primary.main : theme.palette.grey[300]}`,
  borderRadius: '5px',
  textAlign: 'left',
  width: '100%',
  height: '100%',
  ':hover': {
    borderColor: theme.palette.primary.main,
    backgroundColor: theme.palette.grey[100],
  },
  '&> .MuiTypography-root': {
    fontSize: '14px',
    fontWeight: 600,
  },
}));

const StyleRadio = styled(Radio)(({ theme }) => ({
  color: theme.palette.grey[300],
}));

export const RadioCheckField = forwardRef<HTMLDivElement, Omit<FormControlLabelProps, 'control'>>(
  ({ value, label, checked, ...rest }: Omit<FormControlLabelProps, 'control'>, ref) => {
    return (
      <ButtonBase sx={{ width: '100%', height: '100%' }} centerRipple>
        <StyledFormControlLabel
          ref={ref}
          value={value}
          label={label}
          checked={checked}
          {...rest}
          control={<StyleRadio size={'small'} />}
        />
      </ButtonBase>
    );
  }
);

RadioCheckField.displayName = 'RadioCheckField';
