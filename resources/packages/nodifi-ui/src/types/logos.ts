import { LenderLogos } from '../constants';

export type KeyOfLenderLogos = keyof typeof LenderLogos;
export type TypeOfLenderLogos = (typeof LenderLogos)[KeyOfLenderLogos];
