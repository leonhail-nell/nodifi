import { useMaskito } from '@maskito/react';
import { TextField } from '@mui/material';
import { FormEvent } from 'react';
import { mergeRefs } from 'react-merge-refs';
import { MaskedTextFieldProps } from './MaskedTextField.types';

export const MaskedTextField = ({ maskOptions, ptRegister, ...rest }: MaskedTextFieldProps) => {
  const inputRef = useMaskito({ options: maskOptions });
  let fieldProps = {
    ref: inputRef,
  };

  if (ptRegister) {
    fieldProps = Object.assign(ptRegister, {
      ref: mergeRefs([ptRegister.ref, inputRef]),
      onInput: (e: FormEvent<HTMLInputElement>) => ptRegister.onChange(e),
    });
  }

  return <TextField {...fieldProps} {...rest} />;
};
