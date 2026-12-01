import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, PenBox, Sparkles } from 'lucide-react';
import { login } from '@/routes';
import type { User } from '@/types';
import Chat from './chat';

type PageProps = {
    auth: {
        user: User | null;
    };
};

export default function Welcome() {
    const { auth } = usePage<PageProps>().props;
    const isAuthenticated = Boolean(auth.user);

    return (
        <>
            <Head title="Welcome" />
            <div className="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
                <div className="grid gap-4 lg:grid-cols-[1.35fr_0.9fr]">
                    <div className="rounded-xl border border-sidebar-border/70 bg-background p-6 shadow-sm dark:border-sidebar-border">
                        <div className="inline-flex items-center gap-2 rounded-full border border-sidebar-border/70 px-3 py-1 text-xs font-medium uppercase tracking-[0.2em] text-muted-foreground">
                            <Sparkles className="size-3.5" />
                            {isAuthenticated ? 'Signed in' : 'Guest mode'}
                        </div>

                        <h1 className="mt-4 text-3xl font-semibold tracking-tight">
                            Welcome to SQL Antacid
                        </h1>
                        <p className="mt-3 text-sm text-justify text-muted-foreground">
                            SQLAntacid is an advanced, schema-grounded Text-to-SQL web application designed 
                            to transform complex natural language instructions into flawless SQLite queries. 
                            Built upon an innovative hybrid architecture, SQLAntacid bridges the semantic gap 
                            in database interactions by pairing <b className="font-semibold text-foreground">Retrieval-Augmented Generation (RAG)</b> with a 
                            state-of-the-art <b className="font-semibold text-foreground">Self-Correction pipeline (SHARE)</b>. Powered by premium open-source 
                            models like <b className="font-semibold text-foreground">Qwen3-32B</b> and a specialized <b className="font-semibold text-foreground">Phi-4-mini</b> framework, it acts as an 
                            immediate cure for database anomalies, autonomously healing nested query logics 
                            and broken schema links before execution.
                        </p>

                        <div className="mt-6 flex flex-wrap gap-3">
                            {isAuthenticated ? (
                                <Link
                                    href="/chat"
                                    className="inline-flex items-center gap-2 rounded-full bg-foreground px-4 py-2 text-sm font-medium text-background transition-colors hover:opacity-90"
                                >
                                    Open dashboard
                                    <ArrowRight className="size-4" />
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href="/chat"
                                        className="inline-flex items-center gap-2 rounded-full bg-foreground px-4 py-2 text-sm font-medium text-background transition-colors hover:opacity-90"
                                    >
                                        New chat
                                        <PenBox className="size-4" />
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </>
    );
}
