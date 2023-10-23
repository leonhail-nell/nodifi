import { useMaskito } from '@maskito/react';
import { TextField } from '@mui/material';
import { FormEvent } from 'react';
import { mergeRefs } from 'react-merge-refs';
import { MaskedTextFieldProps } from './MaskedTextField.types';

export const MaskedTextField = ({ maskOptions, ptRegister, ...rest }: MaskedTextFieldProps) => {
  const inputRef = useMaskito({ options: maskOptions });
  let registerProps;

  if (ptRegister) {
    registerProps = Object.assign(ptRegister, {
      ref: mergeRefs([ptRegister.ref, inputRef]),
      onInput: (e: FormEvent<HTMLInputElement>) => ptRegister.onChange(e),
    });
  }

  return <TextField {...(registerProps && registerProps)} {...rest} />;
};
