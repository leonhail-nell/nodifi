import { ButtonProps as MUIButtonProps } from "@mui/material";

export type DataAttributes = {
  [key: `data-${string}`]: string | boolean | number | undefined;
};

export type ButtonProps = MUIButtonProps & DataAttributes;
