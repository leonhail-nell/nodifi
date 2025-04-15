import { LMGStaff } from '../constants';

export type KeyOfLMGStaff = keyof typeof LMGStaff;
export type TypeOfLMGStaff = (typeof LMGStaff)[KeyOfLMGStaff];
