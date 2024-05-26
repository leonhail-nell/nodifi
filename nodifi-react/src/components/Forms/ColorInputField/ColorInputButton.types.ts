import { ChangeEvent } from 'react';

export type ColorInputButtonProps = {
  value: string;
  onChange: (value: ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => void;
};
