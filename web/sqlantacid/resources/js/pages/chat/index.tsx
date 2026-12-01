import { Head, usePage } from '@inertiajs/react';
import { Send, Database, Lightbulb } from 'lucide-react';
import { useState, useRef } from 'react';
import { toast } from 'sonner';
import type { User } from '@/types';
import { Input } from '@/components/ui/input';
import { Textarea } from '@/components/ui/textarea';

type PageProps = {
    auth: { user: User | null };
};

const API_URL = 'https://nonutilized-unceremonially-keli.ngrok-free.dev/generate-sql-stream';

export default function Chat() {
    const { auth } = usePage<PageProps>().props;

    const [message, setMessage] = useState('');
    const [schema, setSchema] = useState('');
    const [evidence, setEvidence] = useState('');
    const [sqlOutput, setSqlOutput] = useState('');
    const [isStreaming, setIsStreaming] = useState(false);

    const abortRef = useRef<AbortController | null>(null);

    const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault();

        if (!message.trim() || !schema.trim() || !evidence.trim()) {
            toast.error('Harus mengisi seluruh input field.');
            return;
        }

        if (abortRef.current) abortRef.current.abort();

        const controller = new AbortController();
        abortRef.current = controller;

        setSqlOutput('');
        setIsStreaming(true);

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'ngrok-skip-browser-warning': 'true',
                },
                body: JSON.stringify({
                    question: message,
                    evidence: evidence,
                    db_schema: schema,
                }),
                signal: controller.signal,
            });

            if (!response.ok) throw new Error(`Server error: ${response.status}`);

            const reader = response.body!.getReader();
            const decoder = new TextDecoder();

            while (true) {
                const { done, value } = await reader.read();
                if (done) break;

                const lines = decoder.decode(value, { stream: true }).split('\n');
                for (const line of lines) {
                    if (!line.startsWith('data: ')) continue;
                    try {
                        const data = JSON.parse(line.slice(6));
                        if (data.done) { setIsStreaming(false); break; }
                        if (data.error) { toast.error(`Error: ${data.error}`); setIsStreaming(false); break; }
                        if (data.token) setSqlOutput((prev) => prev + data.token);
                    } catch { /* skip malformed */ }
                }
            }
        } catch (err: any) {
            if (err.name === 'AbortError') return;
            toast.error('Gagal terhubung ke server.');
        } finally {
            setIsStreaming(false);
        }
    };

    const handleStop = () => {
        abortRef.current?.abort();
        setIsStreaming(false);
    };

    const cleanSQL = sqlOutput
        .replace(/```sqlite\n?/gi, '')
        .replace(/```\n?/g, '')
        .trim();

    return (
        <>
            <Head title="ChatSQL" />
            <div className="relative flex flex-1 items-center justify-center overflow-hidden px-4 py-10">

                {/* Background grid */}
                <div
                    className="pointer-events-none absolute inset-0"
                    style={{
                        backgroundImage: `
                            linear-gradient(var(--grid-line) 1px, transparent 1px),
                            linear-gradient(90deg, var(--grid-line) 1px, transparent 1px)
                        `,
                        backgroundSize: '48px 48px',
                    }}
                />

                {/* Glow orbs */}
                <div className="pointer-events-none absolute left-1/2 top-0 h-64 w-[420px] -translate-x-1/2 rounded-full bg-blue-400/10 blur-[80px]" />
                <div className="pointer-events-none absolute bottom-10 right-[10%] h-48 w-48 rounded-full bg-violet-400/10 blur-[80px]" />

                <div className="relative z-10 flex w-full max-w-2xl flex-col items-center gap-8">

                    {/* Heading */}
                    <div className="flex flex-col items-center gap-3 text-center">
                        <div className="inline-flex items-center gap-1.5 rounded-full border border-blue-500/30 bg-blue-500/10 px-3 py-1 font-mono text-[10px] tracking-widest text-blue-600 uppercase dark:text-blue-400">
                            <span className="size-1.5 animate-pulse rounded-full bg-blue-500 dark:bg-blue-400" />
                            SQL Assistant
                        </div>

                        <h1 className="text-3xl font-semibold tracking-tight text-gray-900 dark:text-white/95 sm:text-[32px]">
                            What&apos;s on the{' '}
                            <span className="bg-gradient-to-r from-blue-500 to-violet-500 bg-clip-text text-transparent">
                                agenda
                            </span>{' '}
                            today?
                        </h1>

                        <p className="max-w-md text-[13px] leading-relaxed text-gray-500 dark:text-white/30">
                            Start a new SQL conversation, review your draft,
                            or continue where you left off.
                        </p>
                    </div>

                    {/* Chat box */}
                    <form
                        onSubmit={handleSubmit}
                        className="w-full overflow-hidden rounded-[20px] border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.03] dark:shadow-none"
                    >
                        {/* Question input */}
                        <div className="flex items-center gap-3 px-4 py-3.5">
                            <Input
                                autoFocus
                                placeholder="Ask anything ..."
                                value={message}
                                onChange={(e) => setMessage(e.target.value)}
                                disabled={isStreaming}
                                className="h-auto flex-1 border-0 bg-transparent px-0 text-[13.5px] text-gray-800 shadow-none ring-0 placeholder:text-gray-400 focus-visible:ring-0 disabled:opacity-50 dark:text-white/80 dark:placeholder:text-white/20"
                            />
                            {isStreaming ? (
                                <button
                                    type="button"
                                    onClick={handleStop}
                                    aria-label="Stop generation"
                                    className="inline-flex h-[38px] w-[38px] shrink-0 items-center justify-center rounded-full bg-red-500/80 transition hover:bg-red-500"
                                >
                                    <span className="size-3 rounded-sm bg-white" />
                                </button>
                            ) : (
                                <button
                                    type="submit"
                                    aria-label="Send message"
                                    className="inline-flex h-[38px] w-[38px] shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-violet-500 shadow-[0_4px_16px_rgba(79,120,240,0.25)] transition hover:opacity-90"
                                >
                                    <Send className="size-4 text-white" />
                                </button>
                            )}
                        </div>

                        {/* Divider */}
                        <div className="h-px bg-gray-100 dark:bg-white/[0.06]" />

                        {/* Panels */}
                        <div className="grid md:grid-cols-2">
                            <div className="space-y-2.5 border-b border-gray-100 p-4 dark:border-white/[0.06] md:border-b-0 md:border-r">
                                <label className="flex items-center gap-1.5 font-mono text-[10px] tracking-widest text-gray-400 uppercase dark:text-white/25">
                                    <Database className="size-3 text-blue-500/70 dark:text-blue-400/70" />
                                    Database Schema
                                </label>
                                <Textarea
                                    required
                                    placeholder={`Example:\nusers(id, name, email)\norders(id, user_id, total_amount)`}
                                    value={schema}
                                    onChange={(e) => setSchema(e.target.value)}
                                    disabled={isStreaming}
                                    className="min-h-[110px] resize-none rounded-xl border-gray-200 bg-gray-50 font-mono text-[11.5px] text-gray-600 placeholder:text-gray-300 focus-visible:ring-1 focus-visible:ring-blue-500/30 leading-relaxed disabled:opacity-50 dark:border-white/[0.07] dark:bg-white/[0.03] dark:text-white/45 dark:placeholder:text-white/15"
                                />
                            </div>
                            <div className="space-y-2.5 p-4">
                                <label className="flex items-center gap-1.5 font-mono text-[10px] tracking-widest text-gray-400 uppercase dark:text-white/25">
                                    <Lightbulb className="size-3 text-violet-500/70 dark:text-violet-400/70" />
                                    Evidence
                                </label>
                                <Textarea
                                    required
                                    placeholder={`Example:\n- total_amount means transaction value\n- active users are users with status = 1`}
                                    value={evidence}
                                    onChange={(e) => setEvidence(e.target.value)}
                                    disabled={isStreaming}
                                    className="min-h-[110px] resize-none rounded-xl border-gray-200 bg-gray-50 font-mono text-[11.5px] text-gray-600 placeholder:text-gray-300 focus-visible:ring-1 focus-visible:ring-violet-500/30 leading-relaxed disabled:opacity-50 dark:border-white/[0.07] dark:bg-white/[0.03] dark:text-white/45 dark:placeholder:text-white/15"
                                />
                            </div>
                        </div>
                    </form>

                    {/* SQL Output */}
                    {(cleanSQL || isStreaming) && (
                        <div className="w-full overflow-hidden rounded-[16px] border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.03] dark:shadow-none">
                            <div className="flex items-center justify-between border-b border-gray-100 px-4 py-2.5 dark:border-white/[0.06]">
                                <span className="font-mono text-[10px] tracking-widest text-gray-400 uppercase dark:text-white/25">
                                    Generated SQL
                                </span>
                                {isStreaming && (
                                    <span className="flex items-center gap-1.5 font-mono text-[10px] text-blue-500 dark:text-blue-400">
                                        <span className="size-1.5 animate-pulse rounded-full bg-blue-500 dark:bg-blue-400" />
                                        Generating...
                                    </span>
                                )}
                                {!isStreaming && cleanSQL && (
                                    <button
                                        type="button"
                                        onClick={() => {
                                            navigator.clipboard.writeText(cleanSQL);
                                            toast.success('SQL copied!');
                                        }}
                                        className="font-mono text-[10px] tracking-widest text-gray-400 uppercase transition hover:text-gray-600 dark:text-white/25 dark:hover:text-white/50"
                                    >
                                        Copy
                                    </button>
                                )}
                            </div>
                            <pre className="overflow-x-auto p-4 font-mono text-[12.5px] leading-relaxed text-blue-600 whitespace-pre-wrap break-words dark:text-blue-300">
                                {cleanSQL}
                                {isStreaming && (
                                    <span className="ml-0.5 inline-block h-[14px] w-[2px] animate-pulse rounded-sm bg-violet-500 align-middle dark:bg-violet-400" />
                                )}
                            </pre>
                        </div>
                    )}
                </div>

                <style>{`
                    :root { --grid-line: rgba(0,0,0,0.04); }
                    .dark { --grid-line: rgba(255,255,255,0.022); }
                `}</style>
            </div>
        </>
    );
}