import { MaskitoOptions } from '@maskito/core';
import { TextField } from '@mui/material';
import { ComponentPropsWithoutRef } from 'react';
import { UseFormRegisterReturn } from 'react-hook-form';

export interface MaskedTextFieldProps extends ComponentPropsWithoutRef<typeof TextField> {
  maskOptions?: MaskitoOptions;
  ptRegister?: UseFormRegisterReturn;
}
