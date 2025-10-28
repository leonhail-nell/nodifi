import { ButtonBase, FormControlLabel, Radio, Stack, styled } from '@mui/material';
import { ReactNode } from 'react';
import { useRadioButtonGroupContext } from './RadioButtonGroupContext';

const StyledFormControlLabel = styled(FormControlLabel)(({ theme, checked }) => ({
  paddingTop: 12,
  margin: 0,
  paddingBottom: 12,
  paddingLeft: 14,
  paddingRight: 14,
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

interface RadioButtonProps {
  value: string;
  title: string;
  endIcon?: ReactNode;
}

export const RadioButton = ({ value, title, endIcon }: RadioButtonProps) => {
  const { value: contextValue, onChange } = useRadioButtonGroupContext();

  return (
    <ButtonBase sx={{ width: '100%', height: '100%' }} centerRipple onClick={(e) => onChange?.(e, value)}>
      <StyledFormControlLabel
        value={value}
        label={
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            {title}
            {endIcon}
          </Stack>
        }
        slotProps={{
          typography: {
            sx: { flexGrow: 1 },
          },
        }}
        checked={value === contextValue}
        control={
          <StyleRadio
            size={'small'}
            sx={{
              paddingX: 0,
              paddingY: 0,
              marginY: 1,
              marginX: 1,
            }}
          />
        }
      />
    </ButtonBase>
  );
};

RadioButton.displayName = 'RadioButton';
